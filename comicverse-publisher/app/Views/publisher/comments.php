<?php
/**
 * @var array $comments
 */
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content">
    <div class="comments-section animate-in">
        <div class="page-header"><h1>Reader Comments</h1></div>

        <?php if (empty($comments)): ?>
            <p style="color:gray;">No comments yet.</p>
        <?php else: ?>
            <?php foreach ($comments as $c): ?>
                <div class="card" style="margin-bottom:15px;">
                    <div class="comment-box">
                        <strong><?= e($c['user_email']) ?></strong>
                        <span>on Chapter <?= e($c['chapter_number']) ?></span>
                        <p><?= e($c['body']) ?></p>
                        <form method="POST" action="<?= BASE_URL ?>publisher/comments/reply"
                              style="display:flex;gap:10px;">
                            <input type="hidden" name="chapter_id" value="<?= (int)$c['chapter_id'] ?>">
                            <input type="text" name="body" class="reply-input"
                                   placeholder="Write a reply...">
                            <button class="btn-secondary" type="submit">Reply</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>