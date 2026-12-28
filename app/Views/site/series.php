<?php require __DIR__ . "/header.php"; ?>
    <main class="page-shell detail-layout">
      <section class="series-main">
        <div class="series-overview">
          <div
            class="detail-cover cover-art cover-shadow"
            id="detailCover"
          ></div>
          <div class="series-info">
            <h1 id="seriesTitle">Shadow Realm Chronicles</h1>
            <p class="series-meta">
              <span class="stars">★★★★★</span>
              <strong id="seriesRating">4.7 (1.2k)</strong><span>·</span
              ><span id="seriesStatus">Ongoing</span><span>·</span
              ><span id="seriesType">Comic</span>
            </p>
            <div class="tag-list" id="seriesGenres"></div>
            <p class="series-description" id="seriesDescription"></p>
            <div class="series-actions">
              <a class="primary-button" href="#chapters" id="readFirst"
                >▶ Read First</a
              >
              <a class="secondary-button" href="#chapters" id="continueReading"
                >Continue Ch. 12</a
              >
              <button class="secondary-button" id="bookmarkButton">
                ♥ Bookmark
              </button>
            </div>
          </div>
        </div>
        <section class="chapters-section" id="chapters">
          <div class="section-heading">
            <h2>Chapters (<span id="chapterCount">45</span>)</h2>
            <select id="chapterSort" aria-label="Sort chapters">
              <option value="desc">Newest first</option>
              <option value="asc">Oldest first</option>
            </select>
          </div>
          <div class="chapter-list" id="chapterList"></div>
        </section>
      </section>
    </main>
<?php require __DIR__ . "/footer.php"; ?>
