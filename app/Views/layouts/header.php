<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/admin/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/admin/<?php echo htmlspecialchars($active); ?>.css">
</head>
<body data-base-url="<?php echo htmlspecialchars(BASE_URL); ?>" data-route-url="<?php echo htmlspecialchars(ROUTE_URL); ?>">
