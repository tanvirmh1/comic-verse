<?php
require_once __DIR__ . "/config/bootstrap.php";
require_once __DIR__ . "/controllers/BookmarkController.php";

$bookmarkController = new BookmarkController();
$bookmarkController->handle();
