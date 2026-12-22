<?php
// app/Models/Comment.php
class Comment extends Model {
    protected $table = 'comments';

    public function byPublisherSeries($publisherId) {
        return $this->db->fetchAll(
            "SELECT cm.*, u.email AS user_email, c.number AS chapter_number
             FROM comments cm
             JOIN users u ON u.id = cm.user_id
             JOIN chapters c ON c.id = cm.chapter_id
             JOIN series s ON s.id = c.series_id
             WHERE s.publisher_id = ?
             ORDER BY cm.created_at DESC",
            [$publisherId]
        );
    }

    public function add($chapterId, $userId, $body) {
        $this->db->query(
            "INSERT INTO comments (chapter_id, user_id, body) VALUES (?, ?, ?)",
            [$chapterId, $userId, $body]
        );
        return $this->db->lastInsertId();
    }
}