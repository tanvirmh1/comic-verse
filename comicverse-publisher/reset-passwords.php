<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/app/Core/Database.php';

$db = Database::getInstance();

$accounts = [
    'admin@comicverse.com'     => 'admin123',
    'publisher@comicverse.com' => 'pub123',
    'client@comicverse.com'    => 'client123',
];

foreach ($accounts as $email => $plain) {
    $hash = password_hash($plain, PASSWORD_DEFAULT);
    $db->query("UPDATE users SET password = ? WHERE email = ?", [$hash, $email]);
    echo "Updated {$email} -> {$plain} (hash: " . substr($hash, 0, 10) . "...)<br>";
}

echo "<br><strong>Done. Now go to <a href='" . BASE_URL . "login'>/comicverse-publisher/login</a></strong>";