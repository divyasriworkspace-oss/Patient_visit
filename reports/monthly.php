<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

$sql = "SELECT MONTH(visit_date) AS month_num, MONTHNAME(visit_date) AS month_name, COUNT(*) AS count
FROM visits
GROUP BY YEAR(visit_date), MONTH(visit_date)
ORDER BY YEAR(visit_date), MONTH(visit_date)";

$result = mysqli_query($conn, $sql);
if (!$result) {
    echo "<div class='alert alert-danger'>Error loading monthly report: " . mysqli_error($conn) . "</div>";
    $result = false;
}
?>

<h2>Monthly Visits Report</h2>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
        <tr>
            <th>Month</th>
            <th>Number of Visits</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result) { while ($r = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $r['month_name']; ?></td>
            <td><?php echo $r['count']; ?></td>
        </tr>
        <?php } } else { ?>
        <tr>
            <td colspan="2" class="text-center text-muted">No data found or error occurred.</td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<?php include("../includes/footer.php"); ?>