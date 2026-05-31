<?php

namespace models;

use core\Database;
use mysqli_result;

abstract class BaseModel
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function execute(string $sql, string $types = '', array $params = []): mysqli_result|bool
    {
        return $this->db->query($sql, $types, $params);
    }

    protected function fetchAll(string $sql, string $types = '', array $params = []): array
    {
        $result = $this->execute($sql, $types, $params);
        return $result instanceof mysqli_result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    protected function fetchOne(string $sql, string $types = '', array $params = []): ?array
    {
        $result = $this->execute($sql, $types, $params);
        if (!$result instanceof mysqli_result) {
            return null;
        }

        $row = $result->fetch_assoc();
        return $row ?: null;
    }
}

