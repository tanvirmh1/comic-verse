<?php
/* Setup checker. Open http://localhost/comicverse/check.php, then delete this file once all is OK. */
if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true)) {
    http_response_code(403);
    exit("Local use only.");
}
header("Content-Type: text/plain; charset=utf-8");

function report(bool $ok, string $label, string $fix = ""): void
{
    echo ($ok ? "[OK]   " : "[FAIL] ") . $label . ($ok || $fix === "" ? "" : "\n       FIX: " . $fix) . "\n";
}

report(version_compare(PHP_VERSION, "8.0", ">="), "PHP version " . PHP_VERSION, "Use XAMPP with PHP 8.0 or newer.");
foreach (["mysqli", "mbstring", "fileinfo"] as $extension) {
    report(extension_loaded($extension), "PHP extension " . $extension, "Enable it in php.ini and restart Apache.");
}

/* Read the settings from config.php without running it. */
$config = file_get_contents(__DIR__ . "/config/config.php");
$set = [];
foreach (["DB_HOST", "DB_USER", "DB_PASS", "DB_NAME"] as $key) {
    preg_match('/define\("' . $key . '",\s*"([^"]*)"\)/', $config, $match);
    $set[$key] = $match[1] ?? "";
}
echo "\nDatabase: " . $set["DB_NAME"] . " on " . $set["DB_HOST"] . " as " . $set["DB_USER"] . "\n";

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli($set["DB_HOST"], $set["DB_USER"], $set["DB_PASS"], $set["DB_NAME"]);
    report(true, "Connected to MySQL");
} catch (Throwable $error) {
    report(false, "Connection: " . $error->getMessage(), "Start MySQL, check config/config.php, and import database/comicverse.sql.");
    exit();
}

$needed = [
    "users" => ["full_name", "username", "email", "password", "role", "status", "remember_token"],
    "comics" => ["slug", "publisher_id", "cover", "series_status"],
    "chapters" => ["publish_at"],
    "chapter_pages" => ["position"],
    "bookmarks" => ["comic_id"],
    "comments" => ["parent_id"],
    "applications" => [], "reports" => [], "announcements" => []
];
$good = true;
foreach ($needed as $table => $columns) {
    try {
        $db->query("SELECT " . ($columns ? implode(", ", $columns) : "1") . " FROM " . $table . " LIMIT 1");
        report(true, "Table " . $table);
    } catch (Throwable $error) {
        $good = false;
        report(false, "Table " . $table . ": " . $error->getMessage(), "This is an old or incomplete database. Import database/comicverse.sql again.");
    }
}

if ($good) {
    echo "\n";
    foreach (["admin", "umbrella", "rafi420"] as $name) {
        $row = $db->query("SELECT password, status FROM users WHERE username = '" . $name . "'")->fetch_assoc();
        report(
            $row !== null && $row["status"] === "active" && password_verify("comic123", $row["password"]),
            "Login " . $name . " / comic123",
            "Import database/comicverse.sql again."
        );
    }
}
