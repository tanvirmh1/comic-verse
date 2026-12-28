<?php require __DIR__ . "/header.php"; ?>
<div class="page-header"><h1>Welcome back, <?= e($user["full_name"]) ?>!</h1><p>Here is a quick overview of your content.</p></div>
<div class="stats-grid">
  <div class="stat-card"><h3>Series</h3><p><?= count($series) ?></p></div>
  <div class="stat-card"><h3>Chapters</h3><p><?= array_sum(array_column($series, "chapters")) ?></p></div>
  <div class="stat-card"><h3>Pending</h3><p class="text-warning"><?= count(array_filter($series, fn($s) => $s["status"] === "pending")) ?></p></div>
</div>
<div class="card table-container">
  <table>
    <thead><tr><th>Title / Genres</th><th>Type</th><th>Chapters</th><th>Status</th></tr></thead>
    <tbody>
    <?php if (!$series) { ?><tr><td colspan="5">No series yet.</td></tr><?php } ?>
    <?php foreach ($series as $s) { ?>
      <tr>
        <td><strong><?= e($s["title"]) ?></strong><br><small><?= e($s["genres"]) ?></small></td>
        <td><?= e($s["type"]) ?></td>
        <td><?= (int) $s["chapters"] ?></td>
        <td><span class="badge badge-<?= ["approved" => "success", "rejected" => "danger"][$s["status"]] ?? "warning" ?>"><?= e(ucfirst($s["status"])) ?></span></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . "/footer.php"; ?>
