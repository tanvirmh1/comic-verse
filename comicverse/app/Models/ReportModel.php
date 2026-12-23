<?php

require_once __DIR__ . "/../Core/model.php";

class ReportModel extends Model
{
    public function all(string $filter = "all"): array
    {
        if ($filter === "comment" || $filter === "content") {
            return $this->select(
                "SELECT id, type, author, target, reason, status FROM reports WHERE type = ? ORDER BY id",
                "s",
                [$filter]
            );
        }

        if ($filter === "resolved") {
            return $this->select(
                "SELECT id, type, author, target, reason, status FROM reports WHERE status = 'resolved' ORDER BY id"
            );
        }

        return $this->select("SELECT id, type, author, target, reason, status FROM reports ORDER BY id");
    }

    public function pending(): array
    {
        return $this->select(
            "SELECT id, type, author, target, reason, status FROM reports WHERE status = 'pending' ORDER BY id"
        );
    }

    public function counts(): array
    {
        $row = $this->select(
            "SELECT COUNT(*) AS total, SUM(status = 'pending') AS pending, SUM(status = 'resolved') AS resolved FROM reports"
        )[0];

        return [
            "total" => (int) $row["total"],
            "pending" => (int) $row["pending"],
            "resolved" => (int) $row["resolved"]
        ];
    }

    public function countPending(): int
    {
        return $this->number("SELECT COUNT(*) FROM reports WHERE status = 'pending'");
    }

    public function find(int $id): ?array
    {
        $rows = $this->select(
            "SELECT id, type, author, target, reason, status FROM reports WHERE id = ?",
            "i",
            [$id]
        );
        return $rows[0] ?? null;
    }

    public function resolve(int $id): void
    {
        $this->run("UPDATE reports SET status = 'resolved' WHERE id = ?", "i", [$id]);
    }

    public function delete(int $id): void
    {
        $this->run("DELETE FROM reports WHERE id = ?", "i", [$id]);
    }
}
