<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

$id = $_SESSION['patient_id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: list.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT 
p.*,
TIMESTAMPDIFF(YEAR,p.dob,CURDATE()) AS age,
lv.last_visit,
DATEDIFF(CURDATE(), lv.last_visit) AS days_since,
nf.next_followup
FROM patients p
LEFT JOIN (
    SELECT patient_id, MAX(visit_date) AS last_visit
    FROM visits
    GROUP BY patient_id
) lv ON lv.patient_id = p.patient_id
LEFT JOIN (
    SELECT patient_id, MIN(follow_up_due) AS next_followup
    FROM visits
    WHERE follow_up_due >= CURDATE()
    GROUP BY patient_id
) nf ON nf.patient_id = p.patient_id
WHERE p.patient_id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    header("Location: list.php");
    exit;
}
?>

<h2>Patient Details</h2>
<div class="card">
    <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
        <p class="card-text"><strong>Age:</strong> <?php echo $row['age']; ?> years</p>
        <p class="card-text"><strong>Date of Birth:</strong> <?php echo $row['dob']; ?></p>
        <p class="card-text"><strong>Join Date:</strong> <?php echo $row['join_date']; ?></p>
        <p class="card-text"><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
        <p class="card-text"><strong>Address:</strong> <?php echo htmlspecialchars($row['address']); ?></p>
        <p class="card-text"><strong>Last Visit:</strong> <?php echo $row['last_visit'] ?: 'N/A'; ?></p>
        <p class="card-text"><strong>Days Since Last Visit:</strong> <?php echo $row['days_since'] ?: 'N/A'; ?></p>
        <p class="card-text"><strong>Next Follow-up:</strong> <?php echo $row['next_followup'] ?: 'N/A'; ?></p>
        <div class="d-flex justify-content-end gap-2">
            <form method="POST" action="edit.php" style="display:inline;">
                <input type="hidden" name="patient_id" value="<?php echo $row['patient_id']; ?>">
                <button type="submit" class="btn btn-warning">Edit</button>
            </form>
            <a href="list.php" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>