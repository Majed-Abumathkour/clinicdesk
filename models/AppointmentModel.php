<?php

namespace models;

use RuntimeException;

class AppointmentModel extends BaseModel
{
    public function book(array $data): bool
    {
        $sql = 'INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, status, reason)
                VALUES (?, ?, ?, ?, "pending", ?)';

        try {
            return (bool) $this->execute(
                $sql,
                'iisss',
                [
                    $data['patient_id'],
                    $data['doctor_id'],
                    $data['appt_date'],
                    $data['appt_time'],
                    $data['reason'] ?? null,
                ]
            );
        } catch (RuntimeException $e) {
            return false;
        }
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool
    {
        $sql = 'SELECT id FROM appointments WHERE doctor_id = ? AND appt_date = ? AND appt_time = ? LIMIT 1';
        $row = $this->fetchOne($sql, 'iss', [$doctorId, $date, $time]);

        return $row !== null;
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT a.id, a.patient_id, a.doctor_id, a.appt_date, a.appt_time, a.status, a.reason,
                       a.doctor_notes, a.created_at,
                       pu.name AS patient_name,
                       du.name AS doctor_name,
                       d.user_id AS doctor_user_id,
                       s.name AS specialization_name,
                       p.id AS prescription_id,
                       p.file_path
                FROM appointments a
                INNER JOIN users pu ON pu.id = a.patient_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                LEFT JOIN prescriptions p ON p.appointment_id = a.id
                WHERE a.id = ?
                LIMIT 1';

        return $this->fetchOne($sql, 'i', [$id]);
    }

    public function getByPatient(int $patientId, int $page, array $filters): array
    {
        $offset = max(0, ($page - 1) * ITEMS_PER_PAGE);

        $conditions = ['a.patient_id = ?'];
        $types = 'i';
        $params = [$patientId];

        $this->appendFilters($filters, $conditions, $types, $params, true, false);

        $where = 'WHERE ' . implode(' AND ', $conditions);
        $sql = "SELECT a.id, a.appt_date, a.appt_time, a.status, a.reason,
                       du.name AS doctor_name,
                       s.name AS specialization_name,
                       p.id AS prescription_id
                FROM appointments a
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                LEFT JOIN prescriptions p ON p.appointment_id = a.id
                $where
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ? OFFSET ?";

        $types .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        return $this->fetchAll($sql, $types, $params);
    }

    public function getByDoctor(int $doctorId, int $page, array $filters): array
    {
        $offset = max(0, ($page - 1) * ITEMS_PER_PAGE);

        $conditions = ['a.doctor_id = ?'];
        $types = 'i';
        $params = [$doctorId];

        $this->appendFilters($filters, $conditions, $types, $params, false, false);

        $where = 'WHERE ' . implode(' AND ', $conditions);
        $sql = "SELECT a.id, a.appt_date, a.appt_time, a.status, a.reason, a.doctor_notes,
                       pu.name AS patient_name,
                       p.id AS prescription_id
                FROM appointments a
                INNER JOIN users pu ON pu.id = a.patient_id
                LEFT JOIN prescriptions p ON p.appointment_id = a.id
                $where
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ? OFFSET ?";

        $types .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        return $this->fetchAll($sql, $types, $params);
    }

    public function getAll(int $page, array $filters): array
    {
        $offset = max(0, ($page - 1) * ITEMS_PER_PAGE);

        $conditions = [];
        $types = '';
        $params = [];

        $this->appendFilters($filters, $conditions, $types, $params, true, true);

        $where = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);

        $sql = "SELECT a.id, a.appt_date, a.appt_time, a.status, a.reason, a.doctor_notes,
                       pu.name AS patient_name,
                       du.name AS doctor_name,
                       s.name AS specialization_name,
                       p.id AS prescription_id
                FROM appointments a
                INNER JOIN users pu ON pu.id = a.patient_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                LEFT JOIN prescriptions p ON p.appointment_id = a.id
                $where
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ? OFFSET ?";

        $types .= 'ii';
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        return $this->fetchAll($sql, $types, $params);
    }

    public function countFiltered(string $scope, int $scopeId, array $filters): int
    {
        $conditions = [];
        $types = '';
        $params = [];

        if ($scope === 'patient') {
            $conditions[] = 'a.patient_id = ?';
            $types .= 'i';
            $params[] = $scopeId;
        } elseif ($scope === 'doctor') {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = $scopeId;
        }

        $this->appendFilters($filters, $conditions, $types, $params, $scope !== 'doctor', $scope === 'admin');

        $where = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);

        $joinDoctor = $scope === 'admin' || !empty($filters['doctor_id']) || !empty($filters['patient_name']);
        $joinSql = '';
        if ($joinDoctor) {
            $joinSql .= ' INNER JOIN doctors d ON d.id = a.doctor_id INNER JOIN users du ON du.id = d.user_id ';
        }
        if ($scope === 'admin' || !empty($filters['patient_name'])) {
            $joinSql .= ' INNER JOIN users pu ON pu.id = a.patient_id ';
        }

        $sql = "SELECT COUNT(*) AS total FROM appointments a $joinSql $where";
        $row = $this->fetchOne($sql, $types, $params);

        return (int) ($row['total'] ?? 0);
    }

    public function updateStatus(int $id, string $status, string $notes = ''): bool
    {
        $sql = 'UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?';
        return (bool) $this->execute($sql, 'ssi', [$status, $notes, $id]);
    }

    public function cancelByPatient(int $id, int $patientId): bool
    {
        $sql = 'UPDATE appointments
                SET status = "cancelled"
                WHERE id = ? AND patient_id = ? AND status = "pending"';

        return (bool) $this->execute($sql, 'ii', [$id, $patientId]);
    }

    public function getTodayByDoctor(int $doctorId): array
    {
        $sql = 'SELECT a.id, a.appt_time, a.status, a.reason, pu.name AS patient_name
                FROM appointments a
                INNER JOIN users pu ON pu.id = a.patient_id
                WHERE a.doctor_id = ? AND a.appt_date = CURDATE()
                ORDER BY a.appt_time ASC';

        return $this->fetchAll($sql, 'i', [$doctorId]);
    }

    public function countDoctorMonthly(int $doctorId): int
    {
        $sql = 'SELECT COUNT(*) AS total
                FROM appointments
                WHERE doctor_id = ?
                  AND YEAR(appt_date) = YEAR(CURDATE())
                  AND MONTH(appt_date) = MONTH(CURDATE())';

        $row = $this->fetchOne($sql, 'i', [$doctorId]);
        return (int) ($row['total'] ?? 0);
    }

    public function countDoctorByStatus(int $doctorId, string $status): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM appointments WHERE doctor_id = ? AND status = ?',
            'is',
            [$doctorId, $status]
        );

        return (int) ($row['total'] ?? 0);
    }

    public function getUpcomingByDoctor(int $doctorId, int $limit = 5): array
    {
        $sql = 'SELECT a.id, a.appt_date, a.appt_time, a.status, pu.name AS patient_name
                FROM appointments a
                INNER JOIN users pu ON pu.id = a.patient_id
                WHERE a.doctor_id = ?
                  AND (a.appt_date > CURDATE() OR (a.appt_date = CURDATE() AND a.appt_time >= CURTIME()))
                ORDER BY a.appt_date ASC, a.appt_time ASC
                LIMIT ?';

        return $this->fetchAll($sql, 'ii', [$doctorId, $limit]);
    }

    public function countTodayAll(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS total FROM appointments WHERE appt_date = CURDATE()');
        return (int) ($row['total'] ?? 0);
    }

    public function countThisWeekByStatus(): array
    {
        $sql = 'SELECT status, COUNT(*) AS total
                FROM appointments
                WHERE YEARWEEK(appt_date, 1) = YEARWEEK(CURDATE(), 1)
                GROUP BY status';

        return $this->fetchAll($sql);
    }

    public function getRecentAll(int $limit = 5): array
    {
        $sql = 'SELECT a.id, a.appt_date, a.appt_time, a.status,
                       pu.name AS patient_name,
                       du.name AS doctor_name
                FROM appointments a
                INNER JOIN users pu ON pu.id = a.patient_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                ORDER BY a.created_at DESC
                LIMIT ?';

        return $this->fetchAll($sql, 'i', [$limit]);
    }

    public function getActiveForPatient(int $patientId): array
    {
        $sql = 'SELECT a.id, a.appt_date, a.appt_time, a.status, du.name AS doctor_name
                FROM appointments a
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                WHERE a.patient_id = ? AND a.status IN ("pending", "confirmed")
                ORDER BY a.appt_date ASC, a.appt_time ASC';

        return $this->fetchAll($sql, 'i', [$patientId]);
    }

    public function countCompletedByPatient(int $patientId): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM appointments WHERE patient_id = ? AND status = "completed"',
            'i',
            [$patientId]
        );

        return (int) ($row['total'] ?? 0);
    }

    public function getNextUpcomingForPatient(int $patientId): ?array
    {
        $sql = 'SELECT a.id, a.appt_date, a.appt_time, a.status, du.name AS doctor_name
                FROM appointments a
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                WHERE a.patient_id = ?
                  AND a.status IN ("pending", "confirmed")
                  AND (a.appt_date > CURDATE() OR (a.appt_date = CURDATE() AND a.appt_time >= CURTIME()))
                ORDER BY a.appt_date ASC, a.appt_time ASC
                LIMIT 1';

        return $this->fetchOne($sql, 'i', [$patientId]);
    }

    public function getReportRows(array $filters): array
    {
        $conditions = ['a.appt_date BETWEEN ? AND ?'];
        $types = 'ss';
        $params = [$filters['start_date'], $filters['end_date']];

        if (!empty($filters['doctor_id'])) {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = (int) $filters['doctor_id'];
        }

        if (!empty($filters['status'])) {
            $conditions[] = 'a.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }

        $where = 'WHERE ' . implode(' AND ', $conditions);

        $sql = "SELECT a.id, a.appt_date, a.appt_time, a.status, a.reason,
                       pu.name AS patient_name,
                       du.name AS doctor_name,
                       s.name AS specialization_name
                FROM appointments a
                INNER JOIN users pu ON pu.id = a.patient_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                INNER JOIN specializations s ON s.id = d.specialization_id
                $where
                ORDER BY a.appt_date ASC, a.appt_time ASC";

        return $this->fetchAll($sql, $types, $params);
    }

    public function summarizeStatuses(array $rows): array
    {
        $summary = [];
        foreach ($rows as $row) {
            $status = $row['status'];
            $summary[$status] = ($summary[$status] ?? 0) + 1;
        }

        return $summary;
    }

    private function appendFilters(
        array $filters,
        array &$conditions,
        string &$types,
        array &$params,
        bool $allowDoctorFilter,
        bool $allowPatientSearch
    ): void {
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $conditions[] = 'a.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }

        if ($allowDoctorFilter && !empty($filters['doctor_id'])) {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = (int) $filters['doctor_id'];
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = 'a.appt_date >= ?';
            $types .= 's';
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = 'a.appt_date <= ?';
            $types .= 's';
            $params[] = $filters['date_to'];
        }

        if ($allowPatientSearch && !empty($filters['patient_name'])) {
            $conditions[] = 'pu.name LIKE ?';
            $types .= 's';
            $params[] = '%' . $filters['patient_name'] . '%';
        }
    }
}

