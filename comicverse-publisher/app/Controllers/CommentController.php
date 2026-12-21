<?php
// app/Controllers/CommentController.php
require_once __DIR__ . '/../Models/Comment.php';

class CommentController extends Controller {

    public function index() {
        require_role('publisher');
        $comments = (new Comment())->byPublisherSeries(current_user()['id']);
        $this->view('publisher/comments', ['comments' => $comments]);
    }

    public function reply() {
        require_login();
        $chapterId = (int)($_POST['chapter_id'] ?? 0);
        $body      = trim($_POST['body'] ?? '');
        if ($chapterId && $body) {
            (new Comment())->add($chapterId, current_user()['id'], $body);
        }
        redirect('publisher/comments');
    }
}