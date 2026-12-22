<?php
// app/Models/Series.php
class Series extends Model {
    protected $table = 'series';

    public function byPublisher($publisherId) {
        return $this->db->fetchAll(
            "SELECT * FROM series WHERE publisher_id = ? ORDER BY created_at DESC",
            [$publisherId]
        );
    }

    public function create($publisherId, $title, $type, $genres, $status = 'pending') {
        $this->db->query(
            "INSERT INTO series (publisher_id, title, type, genres, status) VALUES (?, ?, ?, ?, ?)",
            [$publisherId, $title, $type, $genres, $status]
        );
        return $this->db->lastInsertId();
    }

    public function update($id, $title, $type, $genres) {
        return $this->db->query(
            "UPDATE series SET title = ?, type = ?, genres = ?, status = 'pending' WHERE id = ?",
            [$title, $type, $genres, $id]
        );
    }

    public function stats($publisherId) {
        $total   = $this->db->fetchOne(
            "SELECT COUNT(*) AS c FROM series WHERE publisher_id = ?", [$publisherId]
        )['c'] ?? 0;
        $pending = $this->db->fetchOne(
            "SELECT COUNT(*) AS c FROM series WHERE publisher_id = ? AND status = 'pending'",
            [$publisherId]
        )['c'] ?? 0;
        return ['total' => (int)$total, 'pending' => (int)$pending];
    }
}