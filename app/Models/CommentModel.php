<?php

require_once __DIR__ . "/../Core/Model.php";

class CommentModel extends Model
{
    /* Comments on one chapter, each followed by its replies. */
    public function forChapter(int $chapterId): array
    {
        return $this->select(
            "SELECT cm.id, cm.parent_id, cm.body, cm.created_at, u.username
             FROM comments cm JOIN users u ON u.id = cm.user_id
             WHERE cm.chapter_id = ?
             ORDER BY COALESCE(cm.parent_id, cm.id), cm.id",
            "i",
            [$chapterId]
        );
    }

    /* Same order, for every chapter of this publisher's series, newest thread first. */
    public function forPublisher(int $publisherId): array
    {
        return $this->select(
            "SELECT cm.id, cm.parent_id, cm.body, cm.created_at, u.username, ch.number, c.title
             FROM comments cm
             JOIN users u ON u.id = cm.user_id
             JOIN chapters ch ON ch.id = cm.chapter_id
             JOIN comics c ON c.id = ch.comic_id
             WHERE c.publisher_id = ?
             ORDER BY COALESCE(cm.parent_id, cm.id) DESC, cm.id",
            "i",
            [$publisherId]
        );
    }

    /* A top-level comment on one of this publisher's series, or null. */
    public function findForPublisher(int $id, int $publisherId): ?array
    {
        $rows = $this->select(
            "SELECT cm.id, cm.chapter_id FROM comments cm
             JOIN chapters ch ON ch.id = cm.chapter_id
             JOIN comics c ON c.id = ch.comic_id
             WHERE cm.id = ? AND cm.parent_id IS NULL AND c.publisher_id = ?",
            "ii",
            [$id, $publisherId]
        );
        return $rows[0] ?? null;
    }

    public function add(int $chapterId, int $userId, string $body, ?int $parentId = null): void
    {
        $this->run(
            "INSERT INTO comments (chapter_id, user_id, parent_id, body) VALUES (?, ?, ?, ?)",
            "iiis",
            [$chapterId, $userId, $parentId, $body]
        );
    }
}
