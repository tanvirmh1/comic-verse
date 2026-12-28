<?php

require_once __DIR__ . "/../Core/Model.php";

class ApplicationModel extends Model
{
    public function all(): array
    {
        return $this->select("SELECT id, applicant, email, message, status FROM applications ORDER BY id");
    }

    public function pending(): array
    {
        return $this->select(
            "SELECT id, applicant, email, message, status FROM applications WHERE status = 'pending' ORDER BY id"
        );
    }

    public function countPending(): int
    {
        return $this->number("SELECT COUNT(*) FROM applications WHERE status = 'pending'");
    }

    public function find(int $id): ?array
    {
        $rows = $this->select(
            "SELECT id, applicant, email, message, status FROM applications WHERE id = ?",
            "i",
            [$id]
        );
        return $rows[0] ?? null;
    }

    public function decide(int $id, bool $approve): void
    {
        $application = $this->find($id);

        if ($application === null) {
            return;
        }

        $status = $approve ? "approved" : "rejected";
        $role = $approve ? "publisher" : "reader";

        $this->run("UPDATE applications SET status = ? WHERE id = ?", "si", [$status, $id]);
        $this->run(
            "UPDATE users SET role = ?, status = 'active' WHERE email = ? AND role <> 'admin'",
            "ss",
            [$role, $application["email"]]
        );
    }

    public function create(string $applicant, string $email, string $message): void
    {
        $this->run(
            "INSERT INTO applications (applicant, email, message, status) VALUES (?, ?, ?, 'pending')",
            "sss",
            [$applicant, $email, $message]
        );
    }
}
