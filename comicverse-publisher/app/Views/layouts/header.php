<?php
// app/Views/layouts/header.php
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/global.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/dashboard.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/series.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/chapters.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/upload.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/analytics.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/comments.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="dashboard-container">