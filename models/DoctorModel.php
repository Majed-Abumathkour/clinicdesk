<?php

namespace models;

class DoctorModel extends BaseModel
{
    public function findById(int $doctorId): ?array
    {
        $sql = 'SELECT d.id, d.user_id, d.specialization_id, d.bio, d.consultation_fee, d.available_days,
                       u.name, u.email, u.phone, u.avatar,
                       s.name AS specialization_name
                FROM doctors d
                INNER JOIN users u ON u.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                WHERE d.id = ?
                LIMIT 1';

        return $this->fetchOne($sql, 'i', [$doctorId]);
    }

    public function findByUserId(int $userId): ?array
    {
        $sql = 'SELECT d.id, d.user_id, d.specialization_id, d.bio, d.consultation_fee, d.available_days,
                       u.name, u.email, u.phone, u.avatar,
                       s.name AS specialization_name
                FROM doctors d
                INNER JOIN users u ON u.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                WHERE d.user_id = ?
                LIMIT 1';

        return $this->fetchOne($sql, 'i', [$userId]);
    }

    public function getAll(): array
    {
        $sql = 'SELECT d.id, d.user_id, d.specialization_id, d.consultation_fee, d.available_days,
                       u.name, u.avatar,
                       s.name AS specialization_name
                FROM doctors d
                INNER JOIN users u ON u.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                WHERE u.is_active = 1
                ORDER BY u.name ASC';

        return $this->fetchAll($sql);
    }

    public function getAllPaginated(int $page, string $search = ''): array
    {
        $offset = max(0, ($page - 1) * ITEMS_PER_PAGE);
        $conditions = [];
        $types = '';
        $params = [];

        if ($search !== '') {
            $conditions[] = '(u.name LIKE ? OR s.name LIKE ?)';
            $types .= 'ss';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $where = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);

        $sql = "SELECT d.id, d.user_id, d.specialization_id, d.bio, d.consultation_fee, d.available_days,
                       u.name, u.email, u.phone, u.avatar,
                       s.name AS specialization_name
                FROM doctors d
                INNER JOIN users u ON u.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                $where
                ORDER BY u.name ASC
                LIMIT ? OFFSET ?";

        $types .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        return $this->fetchAll($sql, $types, $params);
    }

    public function countAll(string $search = ''): int
    {
        $conditions = [];
        $types = '';
        $params = [];

        if ($search !== '') {
            $conditions[] = '(u.name LIKE ? OR s.name LIKE ?)';
            $types .= 'ss';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $where = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);

        $sql = "SELECT COUNT(*) AS total
                FROM doctors d
                INNER JOIN users u ON u.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                $where";

        $row = $this->fetchOne($sql, $types, $params);
        return (int) ($row['total'] ?? 0);
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days)
                VALUES (?, ?, ?, ?, ?)';

        $this->execute(
            $sql,
            'iisds',
            [
                $data['user_id'],
                $data['specialization_id'],
                $data['bio'] ?? null,
                (float) $data['consultation_fee'],
                $data['available_days'],
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update(int $doctorId, array $data): bool
    {
        $sql = 'UPDATE doctors
                SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ?
                WHERE id = ?';

        return (bool) $this->execute(
            $sql,
            'isdsi',
            [
                $data['specialization_id'],
                $data['bio'] ?? null,
                (float) $data['consultation_fee'],
                $data['available_days'],
                $doctorId,
            ]
        );
    }

    public function getAvailableDays(int $doctorId): array
    {
        $row = $this->fetchOne('SELECT available_days FROM doctors WHERE id = ? LIMIT 1', 'i', [$doctorId]);
        if (!$row || trim((string) $row['available_days']) === '') {
            return [];
        }

        return array_map('trim', explode(',', (string) $row['available_days']));
    }
}

