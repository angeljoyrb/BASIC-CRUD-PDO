<?php
session_start();

include 'db_connection.php';
include 'functions.php';


if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit();
}


if (isset($_GET['id'])) {
    $pdo = db_connect();
    $user_id = $_GET['id'];

    
    if (toggleUserStatus($pdo, $user_id)) {
        
        header("Location: admin_dashboard.php?msg=status_updated");
    } else {
        
        header("Location: admin_dashboard.php?error=update_failed");
    }
} else {
    header("Location: admin_dashboard.php");
}
exit();