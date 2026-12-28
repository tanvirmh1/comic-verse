<?php require __DIR__ . "/header.php"; ?>
<div class="comments-section">
  <div class="page-header"><h1>Reader Comments</h1></div>
  <?php if (!$comments) { ?><p>No comments yet.</p><?php } ?>
  <?php foreach ($comments as $c) { ?>
  <div class="card" style="margin-bottom:10px<?= $c["parent_id"] === null ? "" : ";margin-left:40px" ?>">
    <div class="comment-box">
      <strong><?= e($c["username"]) ?></strong> <span>on <?= e($c["title"]) ?>, Chapter <?= (int) $c["number"] ?></span>
      <p><?= nl2br(e($c["body"])) ?></p>
      <?php if ($c["parent_id"] === null) { ?>
      <form method="post" action="<?= route_url("publisher/comments/reply") ?>">
        <input type="hidden" name="id" value="<?= (int) $c["id"] ?>">
        <input type="text" name="body" class="reply-input" maxlength="1000" required placeholder="Write a reply...">
        <button class="btn-secondary">Reply</button>
      </form>
      <?php } ?>
    </div>
  </div>
  <?php } ?>
</div>
<?php require __DIR__ . "/footer.php"; ?>
