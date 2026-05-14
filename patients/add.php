<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

// insert new patients

// Get current date from DB
$current_date_result = mysqli_query($conn, "SELECT CURDATE() AS today");
if (!$current_date_result) {
    die("Failed to get current date: " . mysqli_error($conn));
}
$current_date_row = mysqli_fetch_assoc($current_date_result);
$current_date = $current_date_row['today'];

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $dob = $_POST['dob'];
    $join_date = $_POST['join_date'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($dob) || empty($join_date)) {
        $error = "Please fill in all required fields.";
    } elseif ($dob > $current_date) {
        $error = "Invalid date of birth.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO patients (name, dob, join_date, phone, address) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "sssss", $name, $dob, $join_date, $phone, $address);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: list.php");
            exit;
        } else {
            $error = "Error adding patient: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-user-plus"></i> Add New Patient</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($error)) echo "<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> $error</div>"; ?>
                    <form method="POST" class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label"><i class="fas fa-user"></i> Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="dob" class="form-label"><i class="fas fa-birthday-cake"></i> Date of Birth *</label>
                            <input type="date" class="form-control" id="dob" name="dob" required>
                        </div>
                        <div class="col-md-6">
                            <label for="join_date" class="form-label"><i class="fas fa-calendar-plus"></i> Join Date *</label>
                            <input type="date" class="form-control" id="join_date" name="join_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label"><i class="fas fa-phone"></i> Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone">
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label"><i class="fas fa-map-marker-alt"></i> Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                        </div>
                        <div class="col-12 d-flex flex-column flex-sm-row justify-content-end gap-2">
                            <a href="list.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" name="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Add Patient
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>