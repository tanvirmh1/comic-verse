<?php require __DIR__ . "/header.php"; ?>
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
<?php require __DIR__ . "/footer.php"; ?>
