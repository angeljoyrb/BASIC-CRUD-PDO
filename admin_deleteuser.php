<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache"); 
header("Expires: 0"); 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';
include 'functions.php';

if (isset($_GET['id'])) {
    $pdo            = db_connect();
    $target_id      = $_GET['id'];          
    $current_user_id = $_SESSION['user_id'];
    $role           = $_SESSION['role'];

   
    if (deleteUser($pdo, $target_id)) {
        echo "<script>
                window.location.replace('admin_dashboard.php?msg=deleted_successfully');
              </script>";
    } else {
        
        header("Location: admin_dashboard.php?error=db_error");
        exit();
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}