<?php
// app/Controllers/SeriesController.php
require_once __DIR__ . '/../Models/Series.php';

class SeriesController extends Controller {

    public function index() {
        require_role('publisher');
        $publisherId = current_user()['id'];
        $series = (new Series())->byPublisher($publisherId);
        $this->view('publisher/series', ['series' => $series]);
    }

    public function store() {
        require_role('publisher');
        $title  = trim($_POST['title'] ?? '');
        $type   = $_POST['type'] ?? 'Comic';
        $genres = trim($_POST['genres'] ?? '') ?: 'Uncategorized';

        if ($title === '') {
            $_SESSION['flash_error'] = 'Title is required.';
            redirect('publisher/series');
        }

        (new Series())->create(current_user()['id'], $title, $type, $genres);
        $_SESSION['flash_success'] = 'Series created successfully.';
        redirect('publisher/series');
    }

    public function update() {
        require_role('publisher');
        $id     = (int)($_POST['id'] ?? 0);
        $title  = trim($_POST['title'] ?? '');
        $type   = $_POST['type'] ?? 'Comic';
        $genres = trim($_POST['genres'] ?? '') ?: 'Uncategorized';

        if ($id && $title) {
            (new Series())->update($id, $title, $type, $genres);
            $_SESSION['flash_success'] = 'Series updated.';
        }
        redirect('publisher/series');
    }

    public function destroy() {
        require_role('publisher');
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            (new Series())->delete($id);
            $_SESSION['flash_success'] = 'Series deleted.';
        }
        redirect('publisher/series');
    }
}