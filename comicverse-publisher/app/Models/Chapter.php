<?php
// app/Models/Chapter.php
class Chapter extends Model {
    protected $table = 'chapters';

    public function byPublisher($publisherId) {
        return $this->db->fetchAll(
            "SELECT c.*, s.title AS series_title
             FROM chapters c
             JOIN series s ON s.id = c.series_id
             WHERE s.publisher_id = ?
             ORDER BY c.created_at DESC",
            [$publisherId]
        );
    }

    public function create($seriesId, $number, $contentType, $textContent = null) {
        $this->db->query(
            "INSERT INTO chapters (series_id, number, content_type, text_content)
             VALUES (?, ?, ?, ?)",
            [$seriesId, $number, $contentType, $textContent]
        );
        return $this->db->lastInsertId();
    }

    public function remove($id) {
        return $this->delete($id);
    }
}