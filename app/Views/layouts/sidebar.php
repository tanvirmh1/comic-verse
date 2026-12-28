<?php
$nav = [
    "dashboard" => "Dashboard",
    "users" => "User Management",
    "content" => "Content Management",
    "moderation" => "Moderation",
    "announcements" => "Announcements"
];
?>
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <h2>ComicVerse</h2>
            <p>Admin Panel</p>
        </div>
        <nav>
            <?php foreach ($nav as $key => $label) { ?>
                <a href="<?php echo route_url("admin/" . $key); ?>"<?php if ($key === $active) echo ' class="active"'; ?>><?php echo $label; ?></a>
            <?php } ?>
        </nav>
        <a href="#" class="logout-link" id="logoutBtn">Logout</a>
    </aside>
