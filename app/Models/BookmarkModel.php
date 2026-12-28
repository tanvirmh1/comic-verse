<?php

require_once __DIR__ . "/../Core/Model.php";

class BookmarkModel extends Model
{
    public function has(int $userId, int $comicId): bool
    {
        return count($this->select("SELECT id FROM bookmarks WHERE user_id = ? AND comic_id = ?", "ii", [$userId, $comicId])) > 0;
    }

    public function add(int $userId, int $comicId): void
    {
        $this->run("INSERT IGNORE INTO bookmarks (user_id, comic_id) VALUES (?, ?)", "ii", [$userId, $comicId]);
    }

    public function remove(int $userId, int $comicId): void
    {
        $this->run("DELETE FROM bookmarks WHERE user_id = ? AND comic_id = ?", "ii", [$userId, $comicId]);
    }
}
