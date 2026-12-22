<?php
/**
 * @var array $series
 */
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content">
    <div class="upload-section animate-in">
        <div class="page-header">
            <h1>Chapter Upload</h1>
            <p>Upload comic chapters (images) or novel chapters (text).</p>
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

        <form method="POST" action="<?= BASE_URL ?>publisher/upload/store" class="card form-card">
            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label>Select Series</label>
                    <select name="series_id" required>
                        <?php foreach ($series as $s): ?>
                            <option value="<?= (int)$s['id'] ?>"><?= e($s['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="flex:1">
                    <label>Chapter Number</label>
                    <input type="number" name="chapter_number" placeholder="e.g. 46" required>
                </div>
            </div>

            <div class="form-group">
                <label>Content Type</label>
                <div class="radio-group">
                    <label><input type="radio" name="content_type" value="comic"
                                  onclick="toggleUploadType('comic')" checked> Comic (Images)</label>
                    <label><input type="radio" name="content_type" value="novel"
                                  onclick="toggleUploadType('novel')"> Novel (Text)</label>
                </div>
            </div>

            <div id="comic-upload" class="form-group">
                <div class="upload-area">
                    <i class="fas fa-images"></i>
                    <p>Drag &amp; drop images here</p>
                    <button type="button" class="btn-secondary">Browse Files</button>
                </div>
            </div>

            <div id="novel-upload" class="form-group hidden">
                <label>Chapter Text</label>
                <textarea name="text_content" rows="8"
                          placeholder="Paste your novel chapter text here..."></textarea>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1">
                    <label>Release Schedule</label>
                    <select name="release_schedule" onchange="toggleScheduleDate(this.value)">
                        <option value="draft">Draft</option>
                        <option value="immediate">Immediate</option>
                        <option value="schedule">Schedule Date</option>
                    </select>
                </div>
                <div class="form-group hidden" id="datePicker" style="flex:1;">
                    <label>Date &amp; Time</label>
                    <input type="date" name="release_date">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Submit for Approval</button>
            </div>
        </form>
    </div>
</main>
<script>
function toggleUploadType(type) {
    document.getElementById('comic-upload').classList.toggle('hidden', type !== 'comic');
    document.getElementById('novel-upload').classList.toggle('hidden', type !== 'novel');
}
function toggleScheduleDate(val) {
    document.getElementById('datePicker').classList.toggle('hidden', val !== 'schedule');
}
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>