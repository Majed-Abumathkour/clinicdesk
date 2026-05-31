<?php

namespace models;

class UserModel extends BaseModel
{
    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, name, email, password, role, phone, avatar, is_active, created_at
                FROM users WHERE id = ? LIMIT 1';
        return $this->fetchOne($sql, 'i', [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT id, name, email, password, role, phone, avatar, is_active, created_at
                FROM users WHERE email = ? LIMIT 1';
        return $this->fetchOne($sql, 's', [$email]);
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO users (name, email, password, role, phone, avatar, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?)';

        $this->execute(
            $sql,
            'ssssssi',
            [
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'],
                $data['phone'] ?? null,
                $data['avatar'] ?? null,
                $data['is_active'] ?? 1,
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE users
                SET name = ?, phone = ?, avatar = ?, is_active = ?
                WHERE id = ?';

        return (bool) $this->execute(
            $sql,
            'sssii',
            [
                $data['name'],
                $data['phone'] ?? null,
                $data['avatar'] ?? null,
                $data['is_active'] ?? 1,
                $id,
            ]
        );
    }

    public function updatePassword(int $id, string $newHash): bool
    {
        $sql = 'UPDATE users SET password = ? WHERE id = ?';
        return (bool) $this->execute($sql, 'si', [$newHash, $id]);
    }

    public function getAllPaginated(int $page, string $role = '', string $search = ''): array
    {
        $offset = max(0, ($page - 1) * ITEMS_PER_PAGE);
        $conditions = [];
        $types = '';
        $params = [];

        if ($role !== '') {
            $conditions[] = 'role = ?';
            $types .= 's';
            $params[] = $role;
        }

        if ($search !== '') {
            $conditions[] = '(name LIKE ? OR email LIKE ?)';
            $types .= 'ss';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $where = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);

        $sql = "SELECT id, name, email, role, phone, avatar, is_active, created_at
                FROM users
                $where
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?";

        $types .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        return $this->fetchAll($sql, $types, $params);
    }

    public function countAll(string $role = '', string $search = ''): int
    {
        $conditions = [];
        $types = '';
        $params = [];

        if ($role !== '') {
            $conditions[] = 'role = ?';
            $types .= 's';
            $params[] = $role;
        }

        if ($search !== '') {
            $conditions[] = '(name LIKE ? OR email LIKE ?)';
            $types .= 'ss';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $where = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);
        $sql = "SELECT COUNT(*) AS total FROM users $where";
        $row = $this->fetchOne($sql, $types, $params);

        return (int) ($row['total'] ?? 0);
    }

    public function toggleActive(int $id): bool
    {
        $sql = 'UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?';
        return (bool) $this->execute($sql, 'i', [$id]);
    }

    public function countByRole(): array
    {
        $sql = 'SELECT role, COUNT(*) AS total FROM users GROUP BY role';
        return $this->fetchAll($sql);
    }
}

