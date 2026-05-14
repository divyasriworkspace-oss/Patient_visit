<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

$sql = "SELECT
p.name,
TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS age,
COUNT(v.visit_id) AS total_visits,
MAX(v.visit_date) AS last_visit,
DATEDIFF(CURDATE(), MAX(v.visit_date)) AS days_since,
(SELECT MIN(follow_up_due) FROM visits WHERE patient_id = p.patient_id AND follow_up_due >= CURDATE()) AS next_followup
FROM patients p
LEFT JOIN visits v ON p.patient_id = v.patient_id
GROUP BY p.patient_id
ORDER BY p.name";

$result = mysqli_query($conn, $sql);
if (!$result) {
    echo "<div class='alert alert-danger'>Error loading summary: " . mysqli_error($conn) . "</div>";
    $result = false;
}
?>

<h2>Patient Summary Report</h2>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Total Visits</th>
            <th>Last Visit</th>
            <th>Days Since</th>
            <th>Next Follow-up</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result) { while ($r = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo $r['age']; ?></td>
            <td><?php echo $r['total_visits']; ?></td>
            <td><?php echo $r['last_visit'] ?: 'N/A'; ?></td>
            <td><?php echo $r['days_since'] ?: 'N/A'; ?></td>
            <td><?php echo $r['next_followup'] ?: 'N/A'; ?></td>
        </tr>
        <?php } } else { ?>
        <tr>
            <td colspan="6" class="text-center text-muted">No data found or error occurred.</td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<?php include("../includes/footer.php"); ?>