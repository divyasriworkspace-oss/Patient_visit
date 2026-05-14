<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthcare System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/patient_visit/includes/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/patient_visit/index.php">
            <i class="fas fa-hospital-alt"></i> Healthcare System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
  
    <ul class="navbar-nav me-auto">

        <li class="nav-item">
            <a class="nav-link" href="/patient_visit/index.php">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="/patient_visit/patients/list.php">
                <i class="fas fa-users"></i> Patients
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="/patient_visit/patients/add.php">
                <i class="fas fa-user-plus"></i> Add Patient
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="/patient_visit/visits/list.php">
                <i class="fas fa-calendar-check"></i> Visits
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="/patient_visit/visits/add.php">
                <i class="fas fa-plus-circle"></i> Add Visit
            </a>
        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
        <li class="nav-item">
            <a class="nav-link" href="/patient_visit/add_user.php">
                <i class="fas fa-user-cog"></i> Add User
            </a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
            <a class="nav-link" href="/patient_visit/reports/summary.php">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>

    </ul>

    <div class="d-flex align-items-center">

        <?php if (isset($_SESSION['loggedin'])) : ?>

            <span class="text-white me-3">
                <i class="fas fa-user"></i>
                <?php echo $_SESSION['username']; ?>
            </span>

            <a href="/patient_visit/logout.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>

        <?php else : ?>

            <a href="/patient_visit/login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>

        <?php endif; ?>

    </div>

</div>
          
        </div>
    </div>
</nav>
    <div class="container mt-4">