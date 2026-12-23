<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "comicverse_db";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    if (is_ajax()) {
        json_response(["success" => false, "message" => "Database connection failed."], 500);
    }
    die("Connection failed: " . $e->getMessage());
}
