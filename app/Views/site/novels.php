<?php require __DIR__ . "/header.php"; ?>
    <main class="page-shell">
      <section class="collection-intro">
        <p class="eyebrow">Explore ComicVerse</p>
        <h1>Explore Novels</h1>
        <p>
          Browse written stories and follow your favourite ongoing or completed
          novels.
        </p>
      </section>

      <div class="collection-toolbar">
        <span class="result-count" id="collectionCount">Loading titles...</span>
        <select id="collectionSort" aria-label="Sort titles">
          <option value="popular">Most popular</option>
          <option value="latest">Latest updates</option>
          <option value="title">Title A–Z</option>
        </select>
      </div>
      <div class="filter-chips" id="collectionFilters">
        <button class="filter-chip active" data-filter="all">All</button>
        <button class="filter-chip" data-filter="Action">Action</button>
        <button class="filter-chip" data-filter="Fantasy">Fantasy</button>
        <button class="filter-chip" data-filter="Adventure">Adventure</button>
        <button class="filter-chip" data-filter="Romance">Romance</button>
        <button class="filter-chip" data-filter="Mystery">Mystery</button>
        <button class="filter-chip" data-filter="Sci-Fi">Sci-Fi</button>
      </div>
      <div class="collection-grid" id="collectionGrid"></div>
    </main>
<?php require __DIR__ . "/footer.php"; ?>
