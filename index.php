<?php
include("auth.php");
include("includes/header.php");
include("config/db.php");

// Get stats
$patient_count_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM patients");
if (!$patient_count_result) {
    $patient_count = 0;
} else {
    $patient_count = mysqli_fetch_assoc($patient_count_result)['count'];
}

$visit_count_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM visits");
if (!$visit_count_result) {
    $visit_count = 0;
} else {
    $visit_count = mysqli_fetch_assoc($visit_count_result)['count'];
}

$recent_visits_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM visits WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
if (!$recent_visits_result) {
    $recent_visits = 0;
} else {
    $recent_visits = mysqli_fetch_assoc($recent_visits_result)['count'];
}

$overdue_followups_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM visits WHERE follow_up_due < CURDATE()");
if (!$overdue_followups_result) {
    $overdue_followups = 0;
} else {
    $overdue_followups = mysqli_fetch_assoc($overdue_followups_result)['count'];
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="hero-banner">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1><i class="fas fa-hospital-alt"></i> Healthcare Management System</h1>
                        <p class="lead">A clean, intuitive admin dashboard for managing patient visits, follow-ups, and reports with confidence.</p>
                    </div>
                    <div class="col-md-4 mt-4 mt-md-0">
                        <div class="button-group">
                            <a href="patients/add.php" class="btn btn-warning btn-lg w-100 w-sm-auto">
                                <i class="fas fa-user-plus"></i> New Patient
                            </a>
                            <a href="visits/add.php" class="btn btn-light btn-lg text-primary w-100 w-sm-auto">
                                <i class="fas fa-calendar-plus"></i> New Visit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stats-card">
                <div class="card-body">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h3><?php echo $patient_count; ?></h3>
                    <p>Total Patients</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stats-card">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-2x mb-2"></i>
                    <h3><?php echo $visit_count; ?></h3>
                    <p>Total Visits</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stats-card">
                <div class="card-body">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h3><?php echo $recent_visits; ?></h3>
                    <p>Visits (Last 30 Days)</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stats-card">
                <div class="card-body">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <h3><?php echo $overdue_followups; ?></h3>
                    <p>Overdue Follow-ups</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Patient Management</h5>
                    <p class="card-text">Add, edit, and view patient records with detailed information.</p>
                    <a href="patients/list.php" class="btn btn-success"><i class="fas fa-list"></i> View patients</a>
                    <a href="patients/add.php" class="btn btn-outline-success ms-2"><i class="fas fa-plus"></i> Add patients</a>
                
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-alt fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Visit Tracking</h5>
                    <p class="card-text">Record patient visits, fees, and schedule follow-ups automatically.</p>
                    <a href="visits/list.php" class="btn btn-success"><i class="fas fa-list"></i> View Visits</a>
                    <a href="visits/add.php" class="btn btn-outline-success ms-2"><i class="fas fa-plus"></i> Add Visit</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Reports & Analytics</h5>
                    <p class="card-text">Generate comprehensive reports on patients, visits, and follow-ups.</p>
                    <a href="reports/summary.php" class="btn btn-info"><i class="fas fa-chart-bar"></i> View Reports</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> Quick Actions</h5>
                </div>
                <div class="card-body quick-actions">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2">
                        <div class="col">
                            <a href="reports/birthdays.php" class="btn btn-warning text-dark w-100">
                                <i class="fas fa-birthday-cake"></i> Upcoming Birthdays
                            </a>
                        </div>
                        <div class="col">
                            <a href="reports/followups.php" class="btn btn-warning text-dark w-100">
                                <i class="fas fa-exclamation-triangle"></i> Overdue Follow-ups
                            </a>
                        </div>
                        <div class="col">
                           <a href="reports/monthly.php" class="btn btn-warning text-dark w-100">
                                <i class="fas fa-calendar-alt"></i> Monthly Visits
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>