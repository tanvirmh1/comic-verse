<?php
$current = $_SERVER['REQUEST_URI'] ?? '';
$nav = [
    'publisher/dashboard' => ['Dashboard', 'fa-home'],
    'publisher/series'    => ['Series',    'fa-book'],
];
?>
<aside class="sidebar">
    <div class="brand">
        <h2>ComicVerse</h2>
        <span>PUBLISHER PANEL</span>
    </div>
    <nav class="menu">
        <?php foreach ($nav as $path => [$label, $icon]): ?>
            <a href="<?= BASE_URL . $path ?>"
               class="nav-link <?= strpos($current, $path) !== false ? 'active' : '' ?>">
                <i class="fas <?= $icon ?>"></i> <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="logout-container">
        <a href="<?= BASE_URL ?>logout"
           class="btn-logout"
           style="display:block;text-align:center;text-decoration:none;">
            Logout
        </a>
    </div>
</aside>