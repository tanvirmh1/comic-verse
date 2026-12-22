<?php
/**
 * @var string $totalViews
 * @var string $followers
 * @var int    $totalSeries
 * @var int    $pendingSeries
 * @var array  $series
 * @var array  $activities
 */
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content">
    <div class="dashboard-section animate-in">
        <div class="page-header">
            <h1>Welcome back, Publisher!</h1>
            <p>Here is a quick overview of your content.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card fade-up"><h3>Total Views</h3><p><?= e($totalViews) ?></p></div>
            <div class="stat-card fade-up" style="animation-delay:0.1s"><h3>Followers</h3><p><?= e($followers) ?></p></div>
            <div class="stat-card fade-up" style="animation-delay:0.2s"><h3>Series</h3><p><?= (int)$totalSeries ?></p></div>
            <div class="stat-card fade-up" style="animation-delay:0.3s"><h3>Pending</h3><p class="text-warning"><?= (int)$pendingSeries ?></p></div>
        </div>

        <div class="dashboard-split">
            <div class="card fade-up" style="animation-delay:0.4s">
                <div class="card-header"><h2>Recent Activity</h2></div>
                <ul class="activity-list">
                    <?php foreach ($activities as $a): ?>
                        <li>
                            <div class="activity-icon bg-<?= e($a['color']) ?>">
                                <i class="fas fa-<?= e($a['icon']) ?>"></i>
                            </div>
                            <div class="activity-details">
                                <p><?= $a['title'] ?></p>
                                <span><?= e($a['time']) ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="card fade-up" style="animation-delay:0.5s">
                <div class="card-header flex-between">
                    <h2>Top Series Overview</h2>
                    <a href="<?= BASE_URL ?>publisher/series" class="text-primary"
                       style="text-decoration:none;font-size:0.85rem;">View All</a>
                </div>
                <div class="table-container">
                    <table class="compact-table">
                        <thead>
                            <tr><th>Series</th><th>Type</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($series as $s): ?>
                            <?php
                            $badge = $s['status'] === 'approved' ? 'success'
                                   : ($s['status'] === 'pending' ? 'warning' : 'danger');
                            ?>
                            <tr>
                                <td><?= e($s['title']) ?></td>
                                <td><?= e($s['type']) ?></td>
                                <td><span class="badge badge-<?= $badge ?>"><?= ucfirst(e($s['status'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>