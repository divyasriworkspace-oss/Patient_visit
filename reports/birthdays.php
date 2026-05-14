<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

$sql = "SELECT *,
TIMESTAMPDIFF(YEAR, dob, CURDATE()) AS age
FROM patients
WHERE
    STR_TO_DATE(DATE_FORMAT(dob, '%m-%d'), '%m-%d')
    BETWEEN STR_TO_DATE(DATE_FORMAT(CURDATE(), '%m-%d'), '%m-%d')
    AND STR_TO_DATE(DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 30 DAY), '%m-%d'), '%m-%d')
ORDER BY DATE_FORMAT(dob, '%m-%d')";

$result = mysqli_query($conn, $sql);
if (!$result) {
    echo "<div class='alert alert-danger'>Error loading birthdays: " . mysqli_error($conn) . "</div>";
    $result = false;
}
?>

<h2>Upcoming Birthdays (Next 30 Days)</h2>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Age</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result) { while ($r = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo $r['dob']; ?></td>
            <td><?php echo $r['age']; ?></td>
        </tr>
        <?php } } else { ?>
        <tr>
            <td colspan="3" class="text-center text-muted">No upcoming birthdays or error occurred.</td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<?php include("../includes/footer.php"); ?>