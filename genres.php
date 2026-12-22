<?php
require_once __DIR__ . "/config/bootstrap.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Explore the ComicVerse library by genre and discover stories that match your interests.">
  <title>Genres — ComicVerse</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php">ComicVerse</a>
    <nav class="main-nav" aria-label="Main navigation"><a href="index.php">Home</a><a href="comics.php">Comics</a><a href="novels.php">Novels</a><a class="active" href="genres.php">Genres</a></nav>
    <form class="search-form" id="searchForm" role="search"><input id="searchInput" type="search" placeholder="Search series..." aria-label="Search series"></form>
    <div class="header-actions" id="accountArea"><?php require __DIR__ . "/views/partials/account.php"; ?></div>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">☰</button>
  </header>
  <main class="page-shell">
    <section class="collection-intro"><p class="eyebrow">Explore ComicVerse</p><h1>Find your next favourite story</h1><p>Explore the ComicVerse library by genre and discover stories that match your interests.</p></section>
    
    <section class="content-section">
      <div class="section-heading"><h2>Browse by genre</h2><span class="result-count">Choose a genre to explore titles</span></div>
      <div class="genre-grid" id="genreGrid"></div>
    </section>
    <section class="content-section" id="genreResultsSection" hidden>
      <div class="section-heading"><h2 id="genreResultsTitle">Titles</h2><button class="filter-chip" id="clearGenre">Clear filter</button></div>
      <div class="collection-grid" id="genreResults"></div>
    </section>

  </main>
  <footer class="site-footer">© 2026 ComicVerse · Your next adventure starts here.</footer>
  <script>window.COMICVERSE_PAGE = "genres";</script>
  <script src="app.js"></script>
</body></html>