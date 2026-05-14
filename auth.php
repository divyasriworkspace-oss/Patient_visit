<?php

//  Authentication check

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user is not logged in → redirect to login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: /patient_visit/login.php");
    exit;
}
?>
