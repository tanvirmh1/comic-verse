<?php
// app/Controllers/ChapterController.php
require_once __DIR__ . '/../Models/Chapter.php';

class ChapterController extends Controller {

    public function index() {
        require_role('publisher');
        $chapters = (new Chapter())->byPublisher(current_user()['id']);
        $this->view('publisher/chapters', ['chapters' => $chapters]);
    }

    public function destroy() {
        require_role('publisher');
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            (new Chapter())->remove($id);
            $_SESSION['flash_success'] = 'Chapter deleted.';
        }
        redirect('publisher/chapters');
    }
}