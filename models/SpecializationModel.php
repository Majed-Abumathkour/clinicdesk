<?php

namespace models;

class SpecializationModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->fetchAll('SELECT id, name FROM specializations ORDER BY name ASC');
    }

    public function create(string $name): int
    {
        $this->execute('INSERT INTO specializations (name) VALUES (?)', 's', [$name]);
        return $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        return (bool) $this->execute('DELETE FROM specializations WHERE id = ?', 'i', [$id]);
    }

    public function isSafeToDelete(int $id): bool
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM doctors WHERE specialization_id = ?',
            'i',
            [$id]
        );

        return ((int) ($row['total'] ?? 0)) === 0;
    }
}

