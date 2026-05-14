<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

// Feature 
// search
// filter
// pagination
// age calculation
// total visit


// Handle patient selection via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['patient_id'], $_POST['action'])) {
    $patient_id = (int)$_POST['patient_id'];
    $_SESSION['patient_id'] = $patient_id;
    
    if ($_POST['action'] === 'view') {
        header("Location: view.php");
    } elseif ($_POST['action'] === 'edit') {
        header("Location: edit.php");
    }
    exit;
}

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

if ($filter === 'with_visits') {
    $where_conditions[] = "(SELECT COUNT(*) FROM visits v WHERE v.patient_id=p.patient_id) > 0";
} elseif ($filter === 'no_visits') {
    $where_conditions[] = "(SELECT COUNT(*) FROM visits v WHERE v.patient_id=p.patient_id) = 0";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get total count for pagination
$count_sql = "SELECT COUNT(*) as total FROM patients p $where_clause";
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
$sql = "SELECT 
p.*,
TIMESTAMPDIFF(YEAR,p.dob,CURDATE()) AS age_years,
TIMESTAMPDIFF(MONTH,p.dob,CURDATE()) % 12 AS age_months,
(SELECT COUNT(*) FROM visits v WHERE v.patient_id=p.patient_id) AS total_visits
FROM patients p
$where_clause
ORDER BY p.name
LIMIT ? OFFSET ?";

$params[] = $per_page;
$params[] = $offset;
$types .= 'ii';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    echo "<div class='alert alert-danger'>Error loading patients: " . mysqli_error($conn) . "</div>";
    $result = false;
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users"></i> Patients List</h2>
        <a href="add.php" class="btn btn-success"><i class="fas fa-plus"></i> Add New Patient</a>
    </div>

    <!-- Search and Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row align-items-end g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search by Name</label>
                    <input type="text" class="form-control" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Enter patient name...">
                </div>
                <div class="col-md-3">
                    <label for="filter" class="form-label">Filter</label>
                    <select class="form-select" id="filter" name="filter">
                        <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>All Patients</option>
                        <option value="with_visits" <?php echo $filter === 'with_visits' ? 'selected' : ''; ?>>With Visits</option>
                        <option value="no_visits" <?php echo $filter === 'no_visits' ? 'selected' : ''; ?>>No Visits</option>
                    </select>
                </div>
               <div class="col-md-3 d-flex align-items-end gap-2">
                   <button type="submit" class="btn btn-primary me-2"><i class="fas fa-search me-1"></i> Search</button>
                    <a href="list.php" class="btn btn-secondary"><i class="fas fa-times me-1"></i> Clear</a>
               </div>
</div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <small class="text-muted">Showing <?php echo min($offset + 1, $total); ?> to <?php echo min($offset + $per_page, $total); ?> of <?php echo $total; ?> patients</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> Name</th>
                            <th><i class="fas fa-birthday-cake"></i> Age</th>
                            <th><i class="fas fa-calendar-check"></i> Total Visits</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result) { while($r = mysqli_fetch_assoc($result)){ ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['name']); ?></td>
                            <td><?php echo $r['age_years']; ?>Y <?php echo $r['age_months']; ?>M</td>
                            <td>
                                <span class="badge bg-primary"><?php echo $r['total_visits']; ?></span>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="patient_id" value="<?php echo $r['patient_id']; ?>">
                                    <button type="submit" name="action" value="view" class="btn btn-info btn-sm" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </form>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="patient_id" value="<?php echo $r['patient_id']; ?>">
                                    <button type="submit" name="action" value="edit" class="btn btn-warning btn-sm" title="Edit Patient">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">No patients found or error occurred.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Patient pagination" class="mt-4">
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