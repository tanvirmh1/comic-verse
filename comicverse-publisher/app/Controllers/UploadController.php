<?php
// app/Controllers/UploadController.php
require_once __DIR__ . '/../Models/Chapter.php';
require_once __DIR__ . '/../Models/Series.php';

class UploadController extends Controller {

    public function index() {
        require_role('publisher');
        $series = (new Series())->byPublisher(current_user()['id']);
        $this->view('publisher/upload', ['series' => $series]);
    }

    public function store() {
        require_role('publisher');
        $seriesId     = (int)($_POST['series_id'] ?? 0);
        $chapterNum   = (int)($_POST['chapter_number'] ?? 0);
        $contentType  = $_POST['content_type'] ?? 'comic';
        $textContent  = trim($_POST['text_content'] ?? '');

        if (!$seriesId || !$chapterNum) {
            $_SESSION['flash_error'] = 'Series and chapter number are required.';
            redirect('publisher/upload');
        }

        (new Chapter())->create($seriesId, $chapterNum, $contentType, $textContent ?: null);
        $_SESSION['flash_success'] = "Chapter {$chapterNum} submitted!";
        redirect('publisher/upload');
    }
}