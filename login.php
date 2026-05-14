<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php");
    exit;
}

include("config/db.php");

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, role FROM users WHERE username = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result && ($row = mysqli_fetch_assoc($result))) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = $row['role'];
                header("Location: index.php");
                exit;
            }
        }
        mysqli_stmt_close($stmt);
    }

    if (!isset($_SESSION['loggedin'])) {
        $error = "Invalid credentials.";
    }
}
include("includes/header.php");
?>
<!-- login form -->
<div class="login-container">
    <div class="card login-card">
        <div class="card-header text-center">
            <h3><i class="fas fa-user-shield me-1"></i> Login</h3>
        </div>
        <div class="card-body">
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <div class="col-12">
                    <label for="username" class="form-label"> Username</label>
                    <input  type="text" class="form-control" id="username" name="username" required >
                </div>

                <div class="col-12">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"  required >
                </div>

                <div class="col-12 d-grid mt-3">
                 <button type="submit" name="login" class="btn btn-primary me-1"><i class="fas fa-sign-in-alt"></i> Login </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>