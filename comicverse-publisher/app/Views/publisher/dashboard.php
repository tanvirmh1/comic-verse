<?php


if (!isset($series) || !is_array($series)) {
    // Not routed properly — redirect to the real route
    header("Location: " . (defined('BASE_URL') ? BASE_URL : '/comicverse/') . "login");
    exit;
}
$totalViews    = $totalViews    ?? '0';
$followers     = $followers     ?? '0';
$totalSeries   = $totalSeries   ?? 0;
$pendingSeries = $pendingSeries ?? 0;
$activities    = $activities    ?? [];

require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content">
    <div class="dashboard-section animate-in">

        <div class="page-header">
            <h1>Welcome back, Publisher!</h1>
            <p>Here is a quick overview of your content.</p>
        </div>

        <!-- Top Stats -->
        <div class="stats-grid">
            <div class="stat-card fade-up">
                <h3>Total Views</h3>
                <p><?= e($totalViews) ?></p>
            </div>
            <div class="stat-card fade-up" style="animation-delay:0.1s">
                <h3>Followers</h3>
                <p><?= e($followers) ?></p>
            </div>
            <div class="stat-card fade-up" style="animation-delay:0.2s">
                <h3>Series</h3>
                <p><?= (int)$totalSeries ?></p>
            </div>
            <div class="stat-card fade-up" style="animation-delay:0.3s">
                <h3>Pending</h3>
                <p class="text-warning"><?= (int)$pendingSeries ?></p>
            </div>
        </div>

        <div class="dashboard-split">

            <!-- Activity -->
            <div class="card fade-up" style="animation-delay:0.4s">
                <div class="card-header"><h2>Recent Activity</h2></div>
                <ul class="activity-list">
                    <?php if (empty($activities)): ?>
                        <li style="color:gray;">No recent activity.</li>
                    <?php else: ?>
                        <?php foreach ($activities as $a): ?>
                            <li>
                                <div class="activity-icon bg-<?= e($a['color'] ?? 'primary') ?>">
                                    <i class="fas fa-<?= e($a['icon'] ?? 'info-circle') ?>"></i>
                                </div>
                                <div class="activity-details">
                                    <p><?= $a['title'] ?? '' ?></p>
                                    <span><?= e($a['time'] ?? '') ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Top Series -->
            <div class="card fade-up" style="animation-delay:0.5s">
                <div class="card-header flex-between">
                    <h2>Top Series Overview</h2>
                    <a href="<?= BASE_URL ?>publisher/series"
                       class="text-primary"
                       style="text-decoration:none;font-size:0.85rem;">View All</a>
                </div>
                <div class="table-container">
                    <table class="compact-table">
                        <thead>
                            <tr><th>Series</th><th>Type</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($series)): ?>
                            <tr><td colspan="3" style="color:gray;">No series yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($series as $s): ?>
                                <tr>
                                    <td><?= e($s['title'] ?? '') ?></td>
                                    <td><?= e($s['type'] ?? '') ?></td>
                                    <td>
                                        <span class="badge badge-<?= ($s['status'] ?? '') === 'approved' ? 'success' : (($s['status'] ?? '') === 'pending' ? 'warning' : 'danger') ?>">
                                            <?= ucfirst(e($s['status'] ?? 'pending')) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>