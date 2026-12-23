<?php

abstract class Model
{
    protected mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    protected function select(string $sql, string $types = "", array $params = []): array
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    protected function run(string $sql, string $types = "", array $params = []): void
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
    }

    protected function number(string $sql): int
    {
        return (int) $this->conn->query($sql)->fetch_row()[0];
    }
}
