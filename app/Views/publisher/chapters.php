<?php require __DIR__ . "/header.php"; ?>
<div class="page-header"><h1>Edit &amp; Reorder Pages</h1><p>Drag pages to reorder them, then save.</p></div>
<?php if (!$chapters) { ?><p>No chapters uploaded yet.</p><?php } ?>
<?php foreach ($chapters as $c) { ?>
<div class="card" style="margin-bottom:20px">
  <h3><?= e($c["title"]) ?> - Chapter <?= (int) $c["number"] ?></h3>
  <p><?= $c["publish_at"] === null ? "Draft" : (strtotime($c["publish_at"]) > time() ? "Scheduled: " . e($c["publish_at"]) : "Published") ?></p>
  <div class="reorder-grid">
    <?php foreach ($c["pages"] as $p) { ?>
    <div class="page-item" draggable="true" data-id="<?= (int) $p["id"] ?>"><img style="width:100px;height:130px;object-fit:cover" loading="lazy" src="<?= e(BASE_URL . $p["path"]) ?>" alt=""></div>
    <?php } ?>
  </div>
  <?php
    $buttons = ["delete" => "Delete chapter"];
    if ($c["pages"]) $buttons = ["reorder" => "Save page order"] + $buttons;
    if ($c["publish_at"] === null || strtotime($c["publish_at"]) > time()) $buttons = ["publish" => "Publish now"] + $buttons;
  ?>
  <?php foreach ($buttons as $action => $label) { ?>
  <form method="post" action="<?= route_url("publisher/chapters/" . $action) ?>" style="display:inline"<?= $action === "delete" ? ' onsubmit="return confirm(\'Delete this chapter?\')"' : '' ?>>
    <input type="hidden" name="id" value="<?= (int) $c["id"] ?>">
    <?php if ($action === "reorder") { ?><input type="hidden" name="pages" class="page-order"><?php } ?>
    <button class="btn-secondary"><?= $label ?></button>
  </form>
  <?php } ?>
</div>
<?php } ?>
<script src="<?= BASE_URL ?>public/js/publisher/chapters.js"></script>
<?php require __DIR__ . "/footer.php"; ?>
