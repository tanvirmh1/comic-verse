<?php
// app/Controllers/AnalyticsController.php
require_once __DIR__ . '/../Models/Series.php';

class AnalyticsController extends Controller {

    public function index() {
        require_role('publisher');
        $publisherId = current_user()['id'];
        $series = (new Series())->byPublisher($publisherId);

        $data = [
            'totalViews'    => '45.2K',
            'avgReadTime'   => '4m 32s',
            'newFollowers'  => '1,240',
            'avgRating'     => '4.7',
            'series'        => $series,
            'topChapters'   => [
                ['series' => 'Shadow Realm Chronicles', 'chapter' => 'Chapter 45', 'views' => '12.4K', 'time' => '6m 15s', 'comments' => 145],
                ['series' => 'Shadow Realm Chronicles', 'chapter' => 'Chapter 44', 'views' => '10.1K', 'time' => '5m 50s', 'comments' => 98],
                ['series' => 'Moonlit Sword Saga',      'chapter' => 'Chapter 12', 'views' => '8.5K',  'time' => '4m 30s', 'comments' => 210],
                ['series' => 'Iron Blossom',            'chapter' => 'Chapter 3',  'views' => '4.2K',  'time' => '3m 10s', 'comments' => 45],
            ],
        ];
        $this->view('publisher/analytics', $data);
    }
}