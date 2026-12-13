<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content">
    <div class="series-section animate-in">

        <div class="page-header flex-between">
            <div>
                <h1>Series Management</h1>
                <p>Create, edit and delete your series.</p>
            </div>
            <button class="btn-primary" onclick="openModal()">
                <i class="fas fa-plus"></i> Create New Series
            </button>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <p style="color:#10b981;margin-bottom:15px;">
                <?= e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
            </p>
        <?php endif; ?>
        <?php if (!empty($_SESSION['flash_error'])): ?>
            <p style="color:#ef4444;margin-bottom:15px;">
                <?= e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            </p>
        <?php endif; ?>

        <div class="card table-container">
            <table id="seriesTable">
                <thead>
                    <tr><th>Title / Genres</th><th>Type</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php if (empty($series)): ?>
                    <tr><td colspan="4" style="color:gray;">No series yet. Click "Create New Series".</td></tr>
                <?php else: ?>
                    <?php foreach ($series as $s): ?>
                        <tr data-id="<?= (int)$s['id'] ?>">
                            <td>
                                <strong class="series-title"><?= e($s['title']) ?></strong><br>
                                <span class="series-genre" style="font-size:12px;color:gray;"><?= e($s['genres']) ?></span>
                            </td>
                            <td class="series-type"><?= e($s['type']) ?></td>
                            <td>
                                <span class="badge badge-<?= $s['status'] === 'approved' ? 'success' : ($s['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                    <?= ucfirst(e($s['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn-icon"
                                        onclick="editSeries(<?= (int)$s['id'] ?>, '<?= e(addslashes($s['title'])) ?>', '<?= e($s['type']) ?>', '<?= e(addslashes($s['genres'])) ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST"
                                      action="<?= BASE_URL ?>publisher/series/delete"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete this series?');">
                                    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                    <button class="btn-icon text-danger" type="submit">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <div id="seriesModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2 id="modalTitle" style="margin-bottom:20px;">Create New Series</h2>
                <form method="POST" action="<?= BASE_URL ?>publisher/series/store" id="seriesForm">
                    <input type="hidden" name="id" id="editId" value="">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" id="newSeriesTitle" required>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select name="type" id="newSeriesType">
                            <option value="Comic">Comic</option>
                            <option value="Novel">Novel</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Genres</label>
                        <input type="text" name="genres" id="newSeriesGenre" placeholder="Action, Fantasy">
                    </div>
                    <button type="submit" class="btn-primary">Save Series</button>
                </form>
            </div>
        </div>

    </div>
</main>
<script>
function openModal() {
    document.getElementById('modalTitle').innerText = 'Create New Series';
    document.getElementById('seriesForm').action = '<?= BASE_URL ?>publisher/series/store';
    document.getElementById('editId').value = '';
    document.getElementById('newSeriesTitle').value = '';
    document.getElementById('newSeriesGenre').value = '';
    document.getElementById('seriesModal').style.display = 'block';
}
function editSeries(id, title, type, genre) {
    document.getElementById('modalTitle').innerText = 'Edit Series';
    document.getElementById('seriesForm').action = '<?= BASE_URL ?>publisher/series/update';
    document.getElementById('editId').value = id;
    document.getElementById('newSeriesTitle').value = title;
    document.getElementById('newSeriesType').value = type;
    document.getElementById('newSeriesGenre').value = genre;
    document.getElementById('seriesModal').style.display = 'block';
}
function closeModal() {
    document.getElementById('seriesModal').style.display = 'none';
}
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>