<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ComicVerse - Publisher</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <?php foreach (["global", "dashboard", "series", "upload", "chapters", "analytics", "comments"] as $css) { ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>public/css/publisher/<?= $css ?>.css">
  <?php } ?>
</head>
<body>
<div class="dashboard-container">
  <aside class="sidebar">
    <div class="brand"><h2>ComicVerse</h2><span>PUBLISHER PANEL</span></div>
    <nav class="menu">
      <?php foreach (["dashboard" => ["home", "Dashboard"], "series" => ["book", "Series Management"], "upload" => ["upload", "Chapter Upload"], "chapters" => ["layer-group", "Manage Chapters"], "analytics" => ["chart-line", "Analytics"], "comments" => ["comments", "Reader Comments"]] as $key => [$icon, $label]) { ?>
      <a href="<?= route_url("publisher/" . $key) ?>"<?= $active === $key ? ' class="active"' : '' ?>><i class="fas fa-<?= $icon ?>"></i> <?= $label ?></a>
      <?php } ?>
    </nav>
    <div class="logout-container">
      <p><a href="<?= route_url() ?>" style="color:#a09eb0">View site</a></p>
      <a class="btn-logout" href="<?= route_url("logout") ?>">Logout</a>
    </div>
  </aside>
  <main class="main-content">
    <?php if ($flash !== "") { ?><div class="card" style="margin-bottom:20px"><?= e($flash) ?></div><?php } ?>
