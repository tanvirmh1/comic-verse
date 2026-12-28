<?php

require_once __DIR__ . "/../Core/Model.php";

class ComicModel extends Model
{
    public function all(): array
    {
        return $this->select("SELECT id, title, publisher, type, (SELECT COUNT(*) FROM chapters ch WHERE ch.comic_id = comics.id) AS chapters, status FROM comics ORDER BY id");
    }

    public function pending(string $type = "all"): array
    {
        if ($type === "comic" || $type === "novel") {
            return $this->select(
                "SELECT id, title, publisher, type, (SELECT COUNT(*) FROM chapters ch WHERE ch.comic_id = comics.id) AS chapters, status FROM comics WHERE status = 'pending' AND LOWER(type) = ? ORDER BY id",
                "s",
                [$type]
            );
        }

        return $this->select(
            "SELECT id, title, publisher, type, (SELECT COUNT(*) FROM chapters ch WHERE ch.comic_id = comics.id) AS chapters, status FROM comics WHERE status = 'pending' ORDER BY id"
        );
    }

    public function approved(): array
    {
        return $this->select(
            "SELECT id, title, publisher, type, (SELECT COUNT(*) FROM chapters ch WHERE ch.comic_id = comics.id) AS chapters, status FROM comics WHERE status = 'approved' ORDER BY id"
        );
    }

    public function count(): int
    {
        return $this->number("SELECT COUNT(*) FROM comics");
    }

    public function countPending(): int
    {
        return $this->number("SELECT COUNT(*) FROM comics WHERE status = 'pending'");
    }

    public function find(int $id): ?array
    {
        $rows = $this->select(
            "SELECT id, title, publisher, type, (SELECT COUNT(*) FROM chapters ch WHERE ch.comic_id = comics.id) AS chapters, status FROM comics WHERE id = ?",
            "i",
            [$id]
        );
        return $rows[0] ?? null;
    }

    public function setStatus(int $id, string $status): void
    {
        $this->run("UPDATE comics SET status = ? WHERE id = ?", "si", [$status, $id]);
    }

    public function delete(int $id): void
    {
        $this->run("DELETE FROM comics WHERE id = ?", "i", [$id]);
    }

    /* Public catalogue: approved series that have at least one released chapter. */
    public function published(): array
    {
        $now = date("Y-m-d H:i:s");
        $rows = $this->select(
            "SELECT c.id, c.slug, c.title, c.type, c.genres, c.description, c.rating, c.series_status, c.cover,
                    GROUP_CONCAT(ch.number ORDER BY ch.number) AS numbers, MAX(ch.publish_at) AS updated
             FROM comics c
             JOIN chapters ch ON ch.comic_id = c.id AND ch.publish_at <= ?
             WHERE c.status = 'approved'
             GROUP BY c.id
             ORDER BY updated DESC, c.id",
            "s",
            [$now]
        );
        return $rows;
    }

    public function idBySlug(string $slug): int
    {
        $rows = $this->select("SELECT id FROM comics WHERE slug = ? AND status = 'approved'", "s", [$slug]);
        return (int) ($rows[0]["id"] ?? 0);
    }

    public function search(string $word): array
    {
        $like = "%" . addcslashes($word, "%_\\") . "%";
        return $this->select(
            "SELECT c.slug AS id, c.title FROM comics c
             WHERE c.status = 'approved' AND (c.title LIKE ? OR c.genres LIKE ?)
               AND EXISTS (SELECT 1 FROM chapters ch WHERE ch.comic_id = c.id AND ch.publish_at <= ?)
             ORDER BY c.title LIMIT 8",
            "sss",
            [$like, $like, date("Y-m-d H:i:s")]
        );
    }

    public function forPublisher(int $publisherId): array
    {
        return $this->select(
            "SELECT id, title, type, genres, description, status, series_status,
                    (SELECT COUNT(*) FROM chapters ch WHERE ch.comic_id = comics.id) AS chapters
             FROM comics WHERE publisher_id = ? ORDER BY id DESC",
            "i",
            [$publisherId]
        );
    }

    public function findOwned(int $id, int $publisherId): ?array
    {
        $rows = $this->select("SELECT * FROM comics WHERE id = ? AND publisher_id = ?", "ii", [$id, $publisherId]);
        return $rows[0] ?? null;
    }

    public function create(int $publisherId, string $publisher, array $d): void
    {
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($d["title"])), '-');
        $slug = substr($slug ?: "series", 0, 100) . "-" . bin2hex(random_bytes(3));
        $this->run(
            "INSERT INTO comics (slug, title, publisher_id, publisher, type, genres, description, series_status, cover, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')",
            "ssissssss",
            [$slug, $d["title"], $publisherId, $publisher, $d["type"], $d["genres"], $d["description"], $d["series_status"], $d["cover"]]
        );
    }

    /* Any edit sends the series back to the admin for review. */
    public function update(int $id, array $d): void
    {
        $this->run(
            "UPDATE comics SET title = ?, type = ?, genres = ?, description = ?, series_status = ?, cover = ?, status = 'pending' WHERE id = ?",
            "ssssssi",
            [$d["title"], $d["type"], $d["genres"], $d["description"], $d["series_status"], $d["cover"], $id]
        );
    }
}
