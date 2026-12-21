<?php
// app/Controllers/DashboardController.php
require_once __DIR__ . '/../Models/Series.php';

class DashboardController extends Controller {

    public function index() {
        require_role('publisher');
        $publisherId = current_user()['id'];

        $seriesModel = new Series();
        $stats  = $seriesModel->stats($publisherId);
        $series = $seriesModel->byPublisher($publisherId);

        // Hard-coded top metrics (could be computed)
        $data = [
            'totalViews'    => '124.5K',
            'followers'     => '8,214',
            'totalSeries'   => $stats['total'],
            'pendingSeries' => $stats['pending'],
            'series'        => $series,
            'activities'    => $this->mockActivities(),
        ];

        $this->view('publisher/dashboard', $data);
    }

    private function mockActivities() {
        return [
            ['icon' => 'check',      'color' => 'success', 'title' => '<strong>Chapter 45</strong> of Shadow Realm Chronicles was approved.', 'time' => '2 hours ago'],
            ['icon' => 'clock',      'color' => 'warning', 'title' => 'New chapter submitted: <strong>Moonlit Sword Saga - Ch 12</strong>.', 'time' => '5 hours ago'],
            ['icon' => 'comment',    'color' => 'primary', 'title' => '<strong>User123</strong> commented on Iron Blossom Chapter 3.', 'time' => '1 day ago'],
            ['icon' => 'user-plus',  'color' => 'primary', 'title' => 'You gained <strong>45 new readers</strong> this week.', 'time' => '2 days ago'],
        ];
    }
}