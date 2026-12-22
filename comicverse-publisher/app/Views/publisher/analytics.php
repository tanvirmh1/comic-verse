<?php
/**
 * @var string $totalViews
 * @var string $avgReadTime
 * @var string $newFollowers
 * @var string $avgRating
 * @var array  $series
 * @var array  $topChapters
 */
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<main class="main-content">
    <div class="analytics-section animate-in">
        <div class="page-header">
            <h1>Analytics Overview</h1>
            <p>Track your performance and reader engagement across all your series.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card fade-up"><h3>Total Views (30 Days)</h3><p><?= e($totalViews) ?></p></div>
            <div class="stat-card fade-up" style="animation-delay:0.1s"><h3>Avg. Read Time</h3><p><?= e($avgReadTime) ?></p></div>
            <div class="stat-card fade-up" style="animation-delay:0.2s"><h3>New Followers</h3><p><?= e($newFollowers) ?></p></div>
            <div class="stat-card fade-up" style="animation-delay:0.3s"><h3>Average Rating</h3><p>★ <?= e($avgRating) ?></p></div>
        </div>

        <div class="card fade-up" style="animation-delay:0.4s;margin-bottom:20px;">
            <div class="card-header"><h2>Views by Series (Last 30 Days)</h2></div>
            <div class="chart-container">
                <?php
                $pct    = [85, 45, 25, 10];
                $colors = ['#8b5cf6', '#a78bfa', '#c4b5fd', '#ddd6fe'];
                $labels = ['85.2K', '24.1K', '12.5K', '2.7K'];
                foreach (array_slice($series, 0, 4) as $i => $s):
                ?>
                    <div class="chart-bar-wrapper">
                        <div class="chart-label"><?= e($s['title']) ?></div>
                        <div class="chart-bar-bg">
                            <div class="chart-bar-fill"
                                 style="width:<?= (int)$pct[$i] ?>%;background:<?= $colors[$i] ?>;">
                                <?= e($labels[$i]) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card fade-up" style="animation-delay:0.5s;">
            <div class="card-header"><h2>Top Performing Chapters</h2></div>
            <div class="table-container">
                <table class="compact-table">
                    <thead>
                        <tr><th>Series</th><th>Chapter</th><th>Views</th><th>Read Time</th><th>Comments</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($topChapters as $row): ?>
                        <tr>
                            <td><?= e($row['series']) ?></td>
                            <td><?= e($row['chapter']) ?></td>
                            <td><?= e($row['views']) ?></td>
                            <td><?= e($row['time']) ?></td>
                            <td><?= (int)$row['comments'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>