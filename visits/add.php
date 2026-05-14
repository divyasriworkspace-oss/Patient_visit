<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

if (isset($_POST['submit'])) {
    $pid = $_POST['patient_id'];
    $date = $_POST['visit_date'];
    $fee = $_POST['fee'];
    $lab = $_POST['lab'];

    if (empty($pid) || empty($date) || !is_numeric($pid)) {
        $error = "Invalid input.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO visits (patient_id, visit_date, consultation_fee, lab_fee, follow_up_due) VALUES (?, ?, ?, ?, DATE_ADD(CAST(? AS DATE), INTERVAL 7 DAY))");
        if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}
        $fee = ($fee === '') ? 0 : $fee;
        $lab = ($lab === '') ? 0 : $lab;
        mysqli_stmt_bind_param($stmt, "isdds", $pid, $date, $fee, $lab, $date);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: list.php");
            exit;
        } else {
            $error = "Error adding visit.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch patients for dropdown
$patients_result = mysqli_query($conn, "SELECT patient_id, name FROM patients ORDER BY name");
?>

<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-calendar-plus"></i> Add New Visit</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($error)) echo "<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> $error</div>"; ?>
                    <form method="POST" class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-control" id="patient_id" name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php while ($p = mysqli_fetch_assoc($patients_result)) { ?>
                                    <option value="<?php echo $p['patient_id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="visit_date" class="form-label">Visit Date *</label>
                            <input type="date" class="form-control" id="visit_date" name="visit_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="fee" class="form-label">Consultation Fee</label>
                            <input type="number" step="0.01" class="form-control" id="fee" name="fee">
                        </div>
                        <div class="col-md-6">
                            <label for="lab" class="form-label">Lab Fee</label>
                            <input type="number" step="0.01" class="form-control" id="lab" name="lab">
                        </div>
                        <div class="col-12 d-flex flex-column flex-sm-row justify-content-end gap-2">
                            <a href="list.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" name="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Add Visit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>