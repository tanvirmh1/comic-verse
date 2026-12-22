<?php
require_once __DIR__ . "/config/bootstrap.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reader — ComicVerse</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="index.php">ComicVerse</a>
      <nav class="main-nav" aria-label="Main navigation">
        <a href="index.php">Home</a><a href="comics.php">Comics</a>
        <a href="novels.php">Novels</a><a href="genres.php">Genres</a>
      </nav>
      <form class="search-form" id="searchForm" role="search">
        <input
          id="searchInput"
          type="search"
          placeholder="Search series..."
          aria-label="Search series"
        />
      </form>
      <div class="header-actions" id="accountArea"><?php require __DIR__ . "/views/partials/account.php"; ?></div>
      <button
        class="menu-toggle"
        id="menuToggle"
        aria-label="Toggle navigation"
      >
        ☰
      </button>
    </header>
    <main class="page-shell reader-shell">
      <div class="reader-heading">
        <a href="series.php" id="backToSeries">← Back to comic</a>
        <h1 id="readerTitle"></h1>
        <span id="readerChapter"></span>
      </div>
      <div class="reader-pages" id="readerPages"></div>
      <div class="reader-navigation">
        <a class="secondary-button" id="previousChapter" href="#"
          >Previous chapter</a
        ><a class="secondary-button" id="nextChapter" href="#">Next chapter</a>
      </div>
    </main>
    <footer class="site-footer">
      © 2026 ComicVerse · Your next adventure starts here.
    </footer>
    <script src="app.js"></script>
  </body>
</html>
