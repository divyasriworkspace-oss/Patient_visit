<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

$sql = "SELECT v.*, p.name, DATEDIFF(CURDATE(), v.follow_up_due) AS days_overdue
FROM visits v
JOIN patients p ON p.patient_id = v.patient_id
WHERE v.follow_up_due IS NOT NULL
AND v.follow_up_due < CURDATE()
ORDER BY v.follow_up_due";

$result = mysqli_query($conn, $sql);
if (!$result) {
    echo "<div class='alert alert-danger'>Error loading follow-ups: " . mysqli_error($conn) . "</div>";
    $result = false;
}
?>

<h2>Overdue Follow-ups</h2>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
        <tr>
            <th>Patient Name</th>
            <th>Visit Date</th>
            <th>Follow-up Due</th>
            <th>Days Overdue</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result) { while ($r = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo $r['visit_date']; ?></td>
            <td><?php echo $r['follow_up_due']; ?></td>
            <td><?php echo $r['days_overdue']; ?></td>
        </tr>
        <?php } } else { ?>
        <tr>
            <td colspan="4" class="text-center text-muted">No overdue follow-ups or error occurred.</td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<?php include("../includes/footer.php"); ?>