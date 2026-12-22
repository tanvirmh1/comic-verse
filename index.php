<?php
require_once __DIR__ . "/config/bootstrap.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Discover comics, novels, genres and the latest chapters on ComicVerse."
    />
    <title>ComicVerse — Discover your next story</title>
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
        <a class="active" href="index.php">Home</a
        ><a href="comics.php">Comics</a> <a href="novels.php">Novels</a
        ><a href="genres.php">Genres</a>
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

    <main class="page-shell">
      <section class="featured-banner">
        <div class="featured-cover cover-art cover-shadow">
          <img id="featuredCover" src="images/eleceed/cover.webp" alt="" />
        </div>
        <div class="featured-copy">
          <p class="eyebrow">Featured</p>
          <h1>Eleceed</h1>
          <p class="muted">
            Action · Fantasy · Supernatural <span class="rating">★ 4.9</span>
          </p>
          <a class="primary-button" href="series.php?id=eleceed">Read Now</a>
        </div>
      </section>

      <section class="content-section" id="popular">
        <div class="section-heading">
          <h2>Popular Today</h2>
          <a href="comics.php?sort=popular" class="view-all">View all ›</a>
        </div>
        <div class="comic-grid" id="popularGrid"></div>
      </section>

      <section class="content-section" id="latest">
        <div class="section-heading">
          <h2>Latest Updates</h2>
          <a href="comics.php?sort=latest" class="view-all">View all ›</a>
        </div>
        <div class="updates-grid" id="updatesGrid"></div>
      </section>
    </main>
    <footer class="site-footer">
      © 2026 ComicVerse · Your next adventure starts here.
    </footer>
    <script src="app.js"></script>
  </body>
</html>
