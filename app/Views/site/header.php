<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/site/styles.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="<?= route_url() ?>">ComicVerse</a>
    <nav class="main-nav" aria-label="Main navigation">
      <?php foreach (["home" => ["", "Home"], "comics" => ["comics", "Comics"], "novels" => ["novels", "Novels"], "genres" => ["genres", "Genres"]] as $key => [$to, $label]) { ?>
        <a href="<?= route_url($to) ?>"<?= $page === $key ? ' class="active"' : '' ?>><?= $label ?></a>
      <?php } ?>
    </nav>
    <form class="search-form" id="searchForm" role="search"><input id="searchInput" type="search" placeholder="Search series..." aria-label="Search series"></form>
    <div class="header-actions" id="accountArea">
      <?php $me = current_user(); if ($me !== null) { ?>
        <div class="account-profile">
          <?php if ($me["role"] !== "reader") { ?><a class="login-link" href="<?= route_url(home_route($me["role"])) ?>">Dashboard</a><?php } ?>
          <span class="user-name"><?= e($me["username"]) ?></span>
          <span class="avatar"><?= e(mb_strtoupper(mb_substr($me["username"], 0, 1))) ?></span>
          <a class="logout-link" href="<?= route_url("logout") ?>">Logout</a>
        </div>
      <?php } else { ?>
        <a class="login-link" href="<?= route_url("login") ?>">Login</a>
        <a class="register-link" href="<?= route_url("register") ?>">Register</a>
      <?php } ?>
    </div>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">☰</button>
  </header>
