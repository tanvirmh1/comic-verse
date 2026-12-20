<?php
// config.php - connects to the database (MySQLi, object-oriented)
// Every page loads this file with require_once "config.php";

$host = "localhost";
$user = "root";     // XAMPP default
$pass = "";         // XAMPP default: no password
$db   = "comicverse_db";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
