<?php
class SeriesController {

    public function index() {
        global $conn;
        require_role('publisher');
        $publisherId = current_user()['id'];

        $stmt = $conn->prepare("SELECT * FROM series WHERE publisher_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $publisherId);
        $stmt->execute();
        $series = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        require __DIR__ . '/../Views/publisher/series.php';
    }

    public function store() {
        global $conn;
        require_role('publisher');

        $title  = trim($_POST['title'] ?? '');
        $type   = $_POST['type'] ?? 'Comic';
        $genres = trim($_POST['genres'] ?? '') ?: 'Uncategorized';

        if ($title === '') {
            $_SESSION['flash_error'] = 'Title is required.';
            redirect('publisher/series');
        }

        $stmt = $conn->prepare(
            "INSERT INTO series (publisher_id, title, type, genres, status) VALUES (?, ?, ?, ?, 'pending')"
        );
        $stmt->bind_param("isss", current_user()['id'], $title, $type, $genres);
        $stmt->execute();
        $stmt->close();

        $_SESSION['flash_success'] = 'Series created successfully.';
        redirect('publisher/series');
    }

    public function update() {
        global $conn;
        require_role('publisher');

        $id     = (int)($_POST['id'] ?? 0);
        $title  = trim($_POST['title'] ?? '');
        $type   = $_POST['type'] ?? 'Comic';
        $genres = trim($_POST['genres'] ?? '') ?: 'Uncategorized';
        $pid    = current_user()['id'];

        if ($id && $title) {
            $stmt = $conn->prepare(
                "UPDATE series
                 SET title = ?, type = ?, genres = ?, status = 'pending'
                 WHERE id = ? AND publisher_id = ?"
            );
            $stmt->bind_param("sssii", $title, $type, $genres, $id, $pid);
            $stmt->execute();
            $stmt->close();
            $_SESSION['flash_success'] = 'Series updated.';
        }
        redirect('publisher/series');
    }

    public function destroy() {
        global $conn;
        require_role('publisher');

        $id  = (int)($_POST['id'] ?? 0);
        $pid = current_user()['id'];

        if ($id) {
            $stmt = $conn->prepare("DELETE FROM series WHERE id = ? AND publisher_id = ?");
            $stmt->bind_param("ii", $id, $pid);
            $stmt->execute();
            $stmt->close();
            $_SESSION['flash_success'] = 'Series deleted.';
        }
        redirect('publisher/series');
    }
}