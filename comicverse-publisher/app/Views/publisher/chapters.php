<?php
/**
 * @var array $chapters
 */
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content">
    <div class="chapters-section animate-in">
        <div class="page-header flex-between">
            <div>
                <h1>Edit &amp; Reorder Pages</h1>
                <p>Drag and drop pages to reorder them.</p>
            </div>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <p style="color:#10b981;margin-bottom:15px;">
                <?= e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
            </p>
        <?php endif; ?>

        <div id="chapterList">
            <?php if (empty($chapters)): ?>
                <p style="color:gray;">No chapters uploaded yet.</p>
            <?php else: ?>
                <?php foreach ($chapters as $chap): ?>
                    <div class="card" style="margin-bottom:20px;">
                        <div class="flex-between" style="margin-bottom:15px;">
                            <h3><?= e($chap['series_title']) ?> - Chapter <?= e($chap['number']) ?></h3>
                            <form method="POST" action="<?= BASE_URL ?>publisher/chapters/delete"
                                  style="display:inline;"
                                  onsubmit="return confirm('Delete this chapter?');">
                                <input type="hidden" name="id" value="<?= (int)$chap['id'] ?>">
                                <button class="btn-icon text-danger" type="submit">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                        <div class="reorder-grid">
                            <div class="page-item" draggable="true">
                                <span class="page-num">Page 1</span>
                                <div class="page-placeholder">
                                    <img style="width:100px;height:130px;"
                                         src="<?= BASE_URL ?>public/img/spidy.jpg" alt="Page 1">
                                </div>
                            </div>
                            <div class="page-item" draggable="true">
                                <span class="page-num">Page 2</span>
                                <div class="page-placeholder">
                                    <img style="width:100px;height:130px;"
                                         src="<?= BASE_URL ?>public/img/2.jpg" alt="Page 2">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var draggedItem = null;
    document.querySelectorAll('.page-item').forEach(function (item) {
        item.addEventListener('dragstart', function () {
            draggedItem = this;
            setTimeout(function () { item.classList.add('dragging'); }, 0);
        });
        item.addEventListener('dragend', function () {
            this.classList.remove('dragging');
            draggedItem = null;
        });
        item.addEventListener('dragover', function (e) { e.preventDefault(); });
        item.addEventListener('dragenter', function (e) {
            e.preventDefault();
            if (this !== draggedItem) {
                var all = Array.prototype.slice.call(
                    this.closest('.reorder-grid').querySelectorAll('.page-item')
                );
                var draggedIdx = all.indexOf(draggedItem);
                var targetIdx  = all.indexOf(this);
                if (draggedIdx < targetIdx) {
                    this.after(draggedItem);
                } else {
                    this.before(draggedItem);
                }
            }
        });
    });
});
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>