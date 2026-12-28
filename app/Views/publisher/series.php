<?php require __DIR__ . "/header.php"; ?>
<div class="page-header"><h1>Series Management</h1><p>Create, edit and delete your series.</p></div>
<div class="card table-container">
  <table>
    <thead><tr><th>Title / Genres</th><th>Type</th><th>Chapters</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (!$series) { ?><tr><td colspan="5">No series yet.</td></tr><?php } ?>
    <?php foreach ($series as $s) { ?>
      <tr>
        <td><strong><?= e($s["title"]) ?></strong><br><small><?= e($s["genres"]) ?></small></td>
        <td><?= e($s["type"]) ?></td>
        <td><?= (int) $s["chapters"] ?></td>
        <td><span class="badge badge-<?= ["approved" => "success", "rejected" => "danger"][$s["status"]] ?? "warning" ?>"><?= e(ucfirst($s["status"])) ?></span></td>
        <td>
          <a class="btn-icon" href="<?= route_url("publisher/series", ["edit" => $s["id"]]) ?>"><i class="fas fa-edit"></i></a>
          <form method="post" action="<?= route_url("publisher/series/delete") ?>" style="display:inline" onsubmit="return confirm('Delete this series and its chapters?')">
            <input type="hidden" name="id" value="<?= (int) $s["id"] ?>">
            <button class="btn-icon text-danger"><i class="fas fa-trash"></i></button>
          </form>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
<?php $v = $editing ?? ["id" => 0, "title" => "", "type" => "Comic", "genres" => "", "description" => "", "series_status" => "Ongoing"]; ?>
<div class="card form-card" style="margin-top:20px">
  <h2><?= $editing ? "Edit Series" : "Create New Series" ?></h2>
  <form method="post" enctype="multipart/form-data" action="<?= route_url($editing ? "publisher/series/update" : "publisher/series/store") ?>">
    <input type="hidden" name="id" value="<?= (int) $v["id"] ?>">
    <div class="form-group"><label>Title</label><input type="text" name="title" maxlength="100" required value="<?= e($v["title"]) ?>"></div>
    <div class="form-group"><label>Type</label><select name="type">
      <?php foreach (["Comic", "Novel"] as $o) { ?><option <?= $v["type"] === $o ? "selected" : "" ?>><?= $o ?></option><?php } ?>
    </select></div>
    <div class="form-group"><label>Genres</label><input type="text" name="genres" maxlength="200" placeholder="Action, Fantasy" value="<?= e($v["genres"]) ?>"></div>
    <div class="form-group"><label>Story status</label><select name="series_status">
      <?php foreach (["Ongoing", "Completed"] as $o) { ?><option <?= $v["series_status"] === $o ? "selected" : "" ?>><?= $o ?></option><?php } ?>
    </select></div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="4"><?= e($v["description"]) ?></textarea></div>
    <div class="form-group"><label>Cover image</label><input type="file" name="cover" accept="image/jpeg,image/png,image/webp"></div>
    <button class="btn-primary">Save Series</button>
  </form>
</div>
<?php require __DIR__ . "/footer.php"; ?>
