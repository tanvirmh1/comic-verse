<?php require __DIR__ . "/header.php"; ?>
    <main class="page-shell">
      <?php if ($announcement) { ?>
      <section class="content-section"><h2><?= e($announcement["title"]) ?></h2><p class="muted"><?= e($announcement["body"]) ?></p></section>
      <?php } ?>
      <?php if ($featured) { ?>
      <section class="featured-banner">
        <div class="featured-cover cover-art cover-shadow"><img id="featuredCover" src="<?= e($featured["cover"]) ?>" alt=""></div>
        <div class="featured-copy">
          <p class="eyebrow">Featured</p>
          <h1><?= e($featured["title"]) ?></h1>
          <p class="muted"><?= e(implode(" · ", $featured["genres"])) ?> <span class="rating">★ <?= e($featured["rating"]) ?></span></p>
          <a class="primary-button" href="<?= route_url("series", ["id" => $featured["id"]]) ?>">Read Now</a>
        </div>
      </section>
      <?php } ?>

      <section class="content-section" id="popular">
        <div class="section-heading">
          <h2>Popular Today</h2>
          <a href="<?= route_url("comics", ["sort" => "popular"]) ?>" class="view-all">View all ›</a>
        </div>
        <div class="comic-grid" id="popularGrid"></div>
      </section>

      <section class="content-section" id="latest">
        <div class="section-heading">
          <h2>Latest Updates</h2>
          <a href="<?= route_url("comics", ["sort" => "latest"]) ?>" class="view-all">View all ›</a>
        </div>
        <div class="updates-grid" id="updatesGrid"></div>
      </section>
    </main>
<?php require __DIR__ . "/footer.php"; ?>
