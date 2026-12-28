<?php require __DIR__ . "/header.php"; ?>
    <main class="page-shell reader-shell">
      <div class="reader-heading">
        <a href="#" id="backToSeries">← Back to comic</a>
        <h1 id="readerTitle"></h1>
        <span id="readerChapter"></span>
      </div>
      <div class="reader-pages" id="readerPages"></div>
      <div class="reader-navigation">
        <a class="secondary-button" id="previousChapter" href="#"
          >Previous chapter</a
        ><a class="secondary-button" id="nextChapter" href="#">Next chapter</a>
      </div>
      <section class="content-section comments-panel" id="comments">
        <h2>Comments (<?= count($comments) ?>)</h2>
        <?php if ($flash !== "") { ?><p class="auth-error"><?= e($flash) ?></p><?php } ?>
        <div class="comment-list">
          <?php if (!$comments) { ?><p class="muted">No comments yet.</p><?php } ?>
          <?php foreach ($comments as $c) { ?>
          <div<?= $c["parent_id"] === null ? "" : ' style="margin-left:28px"' ?>>
            <strong><?= e($c["username"]) ?></strong>
            <p style="margin:4px 0 0"><?= nl2br(e($c["body"])) ?></p>
          </div>
          <?php } ?>
        </div>
        <?php if (current_user() !== null) { ?>
        <form class="comment-form" method="post" action="<?= route_url("comment") ?>">
          <input type="hidden" name="id" value="<?= e($slug) ?>">
          <input type="hidden" name="chapter" value="<?= (int) $chapterData["number"] ?>">
          <input type="text" name="body" maxlength="1000" required placeholder="Write a comment..." aria-label="Comment">
          <button>Post</button>
        </form>
        <?php } else { ?>
        <p class="muted"><a href="<?= route_url("login") ?>">Log in</a> to comment.</p>
        <?php } ?>
      </section>
    </main>
<?php require __DIR__ . "/footer.php"; ?>
