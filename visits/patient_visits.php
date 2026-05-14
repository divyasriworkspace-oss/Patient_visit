<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

// Handle patient selection via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['patient_id'])) {
    $_SESSION['patient_id'] = (int)$_POST['patient_id'];
}

$id = $_SESSION['patient_id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: ../patients/list.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT 
COUNT(*) AS total_visits,
MIN(visit_date) AS first_visit,
MAX(visit_date) AS last_visit,
DATEDIFF(MAX(visit_date), MIN(visit_date)) AS gap
FROM visits
WHERE patient_id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$r = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Get patient name
$stmt = mysqli_prepare($conn, "SELECT name FROM patients WHERE patient_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$patient_result = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($patient_result);
mysqli_stmt_close($stmt);

if (!$patient) {
    header("Location: ../patients/list.php");
    exit;
}
?>

<h2>Visit Summary for <?php echo htmlspecialchars($patient['name']); ?></h2>
<div class="card">
    <div class="card-body">
        <p><strong>Total Visits:</strong> <?php echo $r['total_visits']; ?></p>
        <p><strong>First Visit:</strong> <?php echo $r['first_visit'] ?: 'N/A'; ?></p>
        <p><strong>Last Visit:</strong> <?php echo $r['last_visit'] ?: 'N/A'; ?></p>
        <p><strong>Gap (days):</strong> <?php echo $r['gap'] ?: 'N/A'; ?></p>
    </div>
</div>
<a href="../patients/view.php" class="btn btn-secondary">Back to Patient</a>

<?php include("../includes/footer.php"); ?>