<?php

require_once __DIR__ . "/../Core/Model.php";

class ChapterModel extends Model
{
    public function findPublished(int $comicId, int $number): ?array
    {
        $rows = $this->select(
            "SELECT id, body FROM chapters WHERE comic_id = ? AND number = ? AND publish_at <= ?",
            "iis",
            [$comicId, $number, date("Y-m-d H:i:s")]
        );
        return $rows[0] ?? null;
    }

    public function pages(int $chapterId): array
    {
        return $this->select("SELECT id, path FROM chapter_pages WHERE chapter_id = ? ORDER BY position, id", "i", [$chapterId]);
    }

    public function exists(int $comicId, int $number): bool
    {
        return count($this->select("SELECT id FROM chapters WHERE comic_id = ? AND number = ?", "ii", [$comicId, $number])) > 0;
    }

    public function create(int $comicId, int $number, ?string $body, ?string $publishAt, array $paths): void
    {
        $this->conn->begin_transaction();
        $this->run("INSERT INTO chapters (comic_id, number, body, publish_at) VALUES (?, ?, ?, ?)", "iiss", [$comicId, $number, $body, $publishAt]);
        $chapterId = $this->conn->insert_id;
        foreach ($paths as $position => $path) {
            $this->run("INSERT INTO chapter_pages (chapter_id, path, position) VALUES (?, ?, ?)", "isi", [$chapterId, $path, $position + 1]);
        }
        $this->conn->commit();
    }

    public function forPublisher(int $publisherId): array
    {
        return $this->select(
            "SELECT ch.id, ch.number, ch.publish_at, c.title FROM chapters ch
             JOIN comics c ON c.id = ch.comic_id
             WHERE c.publisher_id = ? ORDER BY c.title, ch.number",
            "i",
            [$publisherId]
        );
    }

    public function owned(int $id, int $publisherId): bool
    {
        return count($this->select(
            "SELECT ch.id FROM chapters ch JOIN comics c ON c.id = ch.comic_id WHERE ch.id = ? AND c.publisher_id = ?",
            "ii",
            [$id, $publisherId]
        )) > 0;
    }

    public function reorder(int $chapterId, array $pageIds): void
    {
        foreach (array_values($pageIds) as $position => $pageId) {
            $this->run("UPDATE chapter_pages SET position = ? WHERE id = ? AND chapter_id = ?", "iii", [$position + 1, (int) $pageId, $chapterId]);
        }
    }

    public function publishNow(int $id): void
    {
        $this->run("UPDATE chapters SET publish_at = ? WHERE id = ?", "si", [date("Y-m-d H:i:s"), $id]);
    }

    public function delete(int $id): void
    {
        $this->run("DELETE FROM chapters WHERE id = ?", "i", [$id]);
    }
}
