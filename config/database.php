<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    if (is_ajax()) {
        json_response(["success" => false, "message" => "Database connection failed."], 500);
    }
    http_response_code(500);
    die("Database connection failed. Import database/comicverse.sql and check config/config.php.");
}
