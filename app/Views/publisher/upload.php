<?php require __DIR__ . "/header.php"; ?>
<div class="page-header"><h1>Chapter Upload</h1><p>Comic series take page images; novel series take text.</p></div>
<div class="card form-card">
  <form method="post" enctype="multipart/form-data" action="<?= route_url("publisher/upload") ?>">
    <div class="form-group"><label>Series</label><select name="series" required>
      <?php foreach ($series as $s) { ?><option value="<?= (int) $s["id"] ?>"><?= e($s["title"]) ?> (<?= e($s["type"]) ?>)</option><?php } ?>
    </select></div>
    <div class="form-group"><label>Chapter Number</label><input type="number" name="number" min="1" required></div>
    <div class="form-group"><label>Page images (comics), ordered by file name</label><input type="file" name="pages[]" multiple accept="image/jpeg,image/png,image/webp"></div>
    <div class="form-group"><label>Chapter Text (novels)</label><textarea name="body" rows="8"></textarea></div>
    <div class="form-group"><label>Release</label><select name="schedule">
      <option value="draft">Draft</option><option value="immediate">Immediate</option><option value="schedule">Schedule Date</option>
    </select></div>
    <div class="form-group"><label>Date &amp; Time (if scheduled)</label><input type="datetime-local" name="publish_at"></div>
    <button class="btn-primary">Save Chapter</button>
  </form>
</div>
<?php require __DIR__ . "/footer.php"; ?>
