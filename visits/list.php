<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

// Get parameters
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'all';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build WHERE clause
$where_conditions = [];
$params = [];
$types = '';

if (!empty($search)) {
    $where_conditions[] = "p.name LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}

if ($filter === 'overdue') {
    $where_conditions[] = "v.follow_up_due IS NOT NULL AND v.follow_up_due < CURDATE()";
} elseif ($filter === 'ok') {
    $where_conditions[] = "v.follow_up_due IS NOT NULL AND v.follow_up_due >= CURDATE()";
} elseif ($filter === 'unknown') {
    $where_conditions[] = "v.follow_up_due IS NULL";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get total count for pagination
$count_sql = "SELECT COUNT(*) as total FROM visits v JOIN patients p ON p.patient_id = v.patient_id $where_clause";
if (!empty($params)) {
    $stmt = mysqli_prepare($conn, $count_sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $count_result = mysqli_stmt_get_result($stmt);
    $total = mysqli_fetch_assoc($count_result)['total'];
    mysqli_stmt_close($stmt);
} else {
    $count_result = mysqli_query($conn, $count_sql);
    $total = mysqli_fetch_assoc($count_result)['total'];
}

$total_pages = ceil($total / $per_page);

// Main query with pagination
$sql = "SELECT v.*, p.name,
DATEDIFF(CURDATE(), v.visit_date) AS days_since,
CASE 
    WHEN v.follow_up_due IS NULL THEN 'UNKNOWN'
    WHEN v.follow_up_due < CURDATE() THEN 'OVERDUE'
    ELSE 'OK'
END AS status
FROM visits v
JOIN patients p ON p.patient_id = v.patient_id
$where_clause
ORDER BY v.visit_date DESC
LIMIT ? OFFSET ?";

$params[] = $per_page;
$params[] = $offset;
$types .= 'ii';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    echo "<div class='alert alert-danger'>Error loading visits: " . mysqli_error($conn) . "</div>";
    $result = false;
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-calendar-check"></i> Visits List</h2>
        <a href="add.php" class="btn btn-success"><i class="fas fa-plus"></i> Add New Visit</a>
    </div>

    <!-- Search and Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label">Search by Patient Name</label>
                    <input type="text" class="form-control" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Enter patient name...">
                </div>
                <div class="col-12 col-md-3">
                    <label for="filter" class="form-label">Filter by Status</label>
                    <select class="form-select" id="filter" name="filter">
                        <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>All Visits</option>
                        <option value="ok" <?php echo $filter === 'ok' ? 'selected' : ''; ?>>OK</option>
                        <option value="overdue" <?php echo $filter === 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                        <option value="unknown" <?php echo $filter === 'unknown' ? 'selected' : ''; ?>>Unknown</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill"><i class="fas fa-search me-1"></i> Search</button>
                    <a href="list.php" class="btn btn-secondary flex-fill"><i class="fas fa-times me-1"></i> Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <small class="text-muted">Showing <?php echo min($offset + 1, $total); ?> to <?php echo min($offset + $per_page, $total); ?> of <?php echo $total; ?> visits</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped">
                <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Visit Date</th>
                    <th>Days Since</th>
                    <th>Status</th>
                    <th>Consultation Fee</th>
                    <th>Lab Fee</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($result) { while ($r = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['name']); ?></td>
                    <td><?php echo $r['visit_date']; ?></td>
                    <td><?php echo $r['days_since']; ?></td>
                    <td>
                    <span class="badge bg-<?php echo $r['status'] == 'OVERDUE' ? 'danger' : 'success'; ?>">
                    <?php echo $r['status']; ?>
                    </span>
                    </td>
                    <td>₹<?php echo number_format($r['consultation_fee'], 2); ?></td>
                    <td><?php echo $r['lab_fee']; ?></td>
                </tr>
                    <?php } } else { ?>
                <tr>
                <td colspan="6" class="text-center text-muted">No visits found or error occurred.</td>
                </tr>
                <?php } ?>
                </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Visit pagination" class="mt-4">
        <ul class="pagination justify-content-center">
            <?php
            $query_params = $_GET;
            unset($query_params['page']);
            $base_url = 'list.php?' . http_build_query($query_params);
            if (!empty($query_params)) $base_url .= '&';
            else $base_url .= '?';
            ?>

            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $base_url; ?>page=<?php echo $page - 1; ?>" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                <a class="page-link" href="<?php echo $base_url; ?>page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
            <?php endfor; ?>

            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo $base_url; ?>page=<?php echo $page + 1; ?>" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php include("../includes/footer.php"); ?>