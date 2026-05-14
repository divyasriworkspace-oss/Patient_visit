<?php
include("../auth.php");
include("../includes/header.php");
include("../config/db.php");

// Handle patient selection via POST from other pages
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['patient_id']) && !isset($_POST['submit'])) {
    $_SESSION['patient_id'] = (int)$_POST['patient_id'];
}

// Get current date from DB
$current_date_result = mysqli_query($conn, "SELECT CURDATE() AS today");
$current_date_row = mysqli_fetch_assoc($current_date_result);
$current_date = $current_date_row['today'];

$id = $_SESSION['patient_id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: list.php");
    exit;
}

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
        $stmt = mysqli_prepare($conn, "UPDATE patients SET name=?, dob=?, join_date=?, phone=?, address=? WHERE patient_id=?");
        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "sssssi", $name, $dob, $join_date, $phone, $address, $id);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: list.php");
            exit;
        } else {
            $error = "Error updating patient.";
            mysqli_stmt_close($stmt);
        }
    }
}

// Fetch existing data
$stmt = mysqli_prepare($conn, "SELECT patient_id, name, dob, join_date, phone, address FROM patients WHERE patient_id=?");
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$patient) {
    header("Location: list.php");
    exit;
}
?>

<h2>Edit Patient</h2>
<?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Name *</label>
        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
    </div>
    <div class="col-md-6">
        <label for="dob" class="form-label">Date of Birth *</label>
        <input type="date" class="form-control" id="dob" name="dob" value="<?php echo $patient['dob']; ?>" required>
    </div>
    <div class="col-md-6">
        <label for="join_date" class="form-label">Join Date *</label>
        <input type="date" class="form-control" id="join_date" name="join_date" value="<?php echo $patient['join_date']; ?>" required>
    </div>
    <div class="col-md-6">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>">
    </div>
    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($patient['address']); ?></textarea>
    </div>
    <div class="col-12">
        <button type="submit" name="submit" class="btn btn-primary">Update Patient</button>
        <a href="list.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?php include("../includes/footer.php"); ?>