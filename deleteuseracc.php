<?php
session_start();

include 'db_connection.php';
include 'functions.php';

// Only proceed if a user is logged in
if (isset($_SESSION['user_id'])) {
    $pdo     = db_connect();
    $user_id = $_SESSION['user_id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$user_id])) {
            // Clear session
            session_unset();
            session_destroy();

            echo "<script>
                    alert('Your account has been successfully deleted.');
                    window.location.replace('login.php');
                  </script>";
            exit();
        } else {
            echo "Error deleting record.";
        }
    } catch (PDOException $e) {
        echo "Error deleting record: " . $e->getMessage();
    }
} else {
    header("Location: login.php");
    exit();
}