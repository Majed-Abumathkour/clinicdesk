<?php

namespace core;

use mysqli;
use mysqli_result;
use mysqli_stmt;
use RuntimeException;

class Database
{
    private static ?self $instance = null;
    private mysqli $conn;

    private function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_errno) {
            throw new RuntimeException('Database connection failed. Check your database configuration.');
        }

        $this->conn->set_charset('utf8mb4');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function query(string $sql, string $types = '', array $params = []): mysqli_result|bool
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt instanceof mysqli_stmt) {
            throw new RuntimeException('A database operation failed while preparing a statement.');
        }

        if ($types !== '' && !empty($params)) {
            $this->bindParams($stmt, $types, $params);
        }

        if (!$stmt->execute()) {
            throw new RuntimeException('A database operation failed while executing a statement.');
        }

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result;
        }

        return true;
    }

    public function lastInsertId(): int
    {
        return (int) $this->conn->insert_id;
    }

    private function bindParams(mysqli_stmt $stmt, string $types, array $params): void
    {
        $refs = [];
        foreach ($params as $i => $value) {
            $refs[$i] = &$params[$i];
        }

        array_unshift($refs, $types);
        call_user_func_array([$stmt, 'bind_param'], $refs);
    }
}

