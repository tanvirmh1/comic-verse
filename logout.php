<?php
require_once __DIR__ . "/config/bootstrap.php";
require_once __DIR__ . "/controllers/AuthController.php";

$controller = new AuthController();
$controller->logout();
