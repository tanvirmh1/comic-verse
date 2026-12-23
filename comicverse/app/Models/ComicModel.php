<?php

require_once __DIR__ . "/../Core/model.php";

class ComicModel extends Model
{
    public function all(): array
    {
        return $this->select("SELECT id, title, publisher, type, chapters, status FROM comics ORDER BY id");
    }

    public function pending(string $type = "all"): array
    {
        if ($type === "comic" || $type === "novel") {
            return $this->select(
                "SELECT id, title, publisher, type, chapters, status FROM comics WHERE status = 'pending' AND LOWER(type) = ? ORDER BY id",
                "s",
                [$type]
            );
        }

        return $this->select(
            "SELECT id, title, publisher, type, chapters, status FROM comics WHERE status = 'pending' ORDER BY id"
        );
    }

    public function approved(): array
    {
        return $this->select(
            "SELECT id, title, publisher, type, chapters, status FROM comics WHERE status = 'approved' ORDER BY id"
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
            "SELECT id, title, publisher, type, chapters, status FROM comics WHERE id = ?",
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
}
