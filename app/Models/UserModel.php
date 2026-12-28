<?php

require_once __DIR__ . "/../Core/Model.php";

class UserModel extends Model
{
    public function all(string $filter = "all"): array
    {
        if ($filter === "reader" || $filter === "publisher") {
            return $this->select(
                "SELECT id, full_name, email, role, status FROM users WHERE role = ? ORDER BY id",
                "s",
                [$filter]
            );
        }

        if ($filter === "suspended") {
            return $this->select(
                "SELECT id, full_name, email, role, status FROM users WHERE role <> 'admin' AND status IN ('suspended', 'banned') ORDER BY id"
            );
        }

        return $this->select("SELECT id, full_name, email, role, status FROM users WHERE role <> 'admin' ORDER BY id");
    }

    public function count(): int
    {
        return $this->number("SELECT COUNT(*) FROM users WHERE role <> 'admin'");
    }

    public function find(int $id): ?array
    {
        $rows = $this->select("SELECT id, full_name, username, email, role, status FROM users WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    public function setStatus(int $id, string $status): void
    {
        $this->run("UPDATE users SET status = ? WHERE id = ?", "si", [$status, $id]);
    }

    public function delete(int $id): void
    {
        $this->run("DELETE FROM users WHERE id = ?", "i", [$id]);
    }

    public function findForLogin(string $identity): ?array
    {
        $rows = $this->select(
            "SELECT * FROM users WHERE LOWER(email) = LOWER(?) OR LOWER(username) = LOWER(?) LIMIT 1",
            "ss",
            [$identity, $identity]
        );
        return $rows[0] ?? null;
    }

    public function findByRememberToken(string $tokenHash): ?array
    {
        $rows = $this->select("SELECT * FROM users WHERE remember_token = ? LIMIT 1", "s", [$tokenHash]);
        return $rows[0] ?? null;
    }

    public function setRememberToken(int $id, string $tokenHash, string $expiresAt): void
    {
        $this->run(
            "UPDATE users SET remember_token = ?, remember_expires_at = ? WHERE id = ?",
            "ssi",
            [$tokenHash, $expiresAt, $id]
        );
    }

    public function clearRememberToken(int $id): void
    {
        $this->run("UPDATE users SET remember_token = NULL, remember_expires_at = NULL WHERE id = ?", "i", [$id]);
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->run("UPDATE users SET password = ? WHERE id = ?", "si", [$hash, $id]);
    }

    public function emailExists(string $email): bool
    {
        return count($this->select("SELECT id FROM users WHERE email = ?", "s", [$email])) > 0;
    }

    public function usernameExists(string $username): bool
    {
        return count($this->select("SELECT id FROM users WHERE username = ?", "s", [$username])) > 0;
    }

    public function create(string $fullName, string $username, string $email, string $hash): void
    {
        $this->run(
            "INSERT INTO users (full_name, username, email, password, role, status) VALUES (?, ?, ?, ?, 'reader', 'active')",
            "ssss",
            [$fullName, $username, $email, $hash]
        );
    }
}
