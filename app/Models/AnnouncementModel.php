<?php

require_once __DIR__ . "/../Core/Model.php";

class AnnouncementModel extends Model
{
    public function all(): array
    {
        return $this->select("SELECT id, title, body, featured FROM announcements ORDER BY id");
    }

    public function find(int $id): ?array
    {
        $rows = $this->select("SELECT id, title, body, featured FROM announcements WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    public function validate(array $input): array
    {
        $errors = [];

        if ($input["title"] === "") {
            $errors["title"] = "Please enter an announcement title.";
        } elseif (mb_strlen($input["title"]) > 100) {
            $errors["title"] = "Title must be 100 characters or less.";
        }

        if ($input["body"] === "") {
            $errors["body"] = "Please enter the announcement message.";
        } elseif (mb_strlen($input["body"]) > 1000) {
            $errors["body"] = "Message must be 1000 characters or less.";
        }

        if ($input["featured"] !== "" && $input["featured"] !== "yes") {
            $errors["featured"] = "Invalid featured value.";
        }

        return $errors;
    }

    public function create(array $input): void
    {
        $featured = ($input["featured"] === "yes") ? 1 : 0;

        $this->run(
            "INSERT INTO announcements (title, body, featured) VALUES (?, ?, ?)",
            "ssi",
            [$input["title"], $input["body"], $featured]
        );
    }

    public function delete(int $id): void
    {
        $this->run("DELETE FROM announcements WHERE id = ?", "i", [$id]);
    }

    public function featured(): ?array
    {
        $rows = $this->select("SELECT title, body FROM announcements WHERE featured = 1 ORDER BY id DESC LIMIT 1");
        return $rows[0] ?? null;
    }
}
