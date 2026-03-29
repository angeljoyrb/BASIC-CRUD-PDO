<?php
function db_connect() {
$servername = "localhost";
$username   = "root";
$password   = "AJRB128@ajrb";
$dbname     = "pdo_user_db";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    return $pdo;
    } catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
}
?>
