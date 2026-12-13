<?php
class DashboardController {

    public function index() {
        global $conn;
        require_role('publisher');
        $publisherId = current_user()['id'];

        // Load this publisher's series from MySQL
        $stmt = $conn->prepare("SELECT * FROM series WHERE publisher_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $publisherId);
        $stmt->execute();
        $series = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Compute stats
        $totalSeries   = count($series);
        $pendingSeries = 0;
        foreach ($series as $s) {
            if ($s['status'] === 'pending') $pendingSeries++;
        }

        // Static metrics (future: computed from chapters/views table)
        $totalViews = '124.5K';
        $followers  = '8,214';

        // Mock activity feed
        $activities = [
            ['icon' => 'check',     'color' => 'success', 'title' => '<strong>Chapter 45</strong> of Shadow Realm Chronicles was approved.', 'time' => '2 hours ago'],
            ['icon' => 'clock',     'color' => 'warning', 'title' => 'New chapter submitted: <strong>Moonlit Sword Saga - Ch 12</strong>.', 'time' => '5 hours ago'],
            ['icon' => 'comment',   'color' => 'primary', 'title' => '<strong>User123</strong> commented on Iron Blossom Chapter 3.', 'time' => '1 day ago'],
            ['icon' => 'user-plus', 'color' => 'primary', 'title' => 'You gained <strong>45 new readers</strong> this week.', 'time' => '2 days ago'],
        ];

        require __DIR__ . '/../Views/publisher/dashboard.php';
    }
}