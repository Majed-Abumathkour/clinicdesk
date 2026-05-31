<?php

namespace models;

class PrescriptionModel extends BaseModel
{
    public function findByAppointmentId(int $apptId): ?array
    {
        $sql = 'SELECT id, appointment_id, diagnosis, medications, notes, file_path, created_at
                FROM prescriptions
                WHERE appointment_id = ?
                LIMIT 1';

        return $this->fetchOne($sql, 'i', [$apptId]);
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path)
                VALUES (?, ?, ?, ?, ?)';

        $this->execute(
            $sql,
            'issss',
            [
                $data['appointment_id'],
                $data['diagnosis'],
                $data['medications'],
                $data['notes'] ?? null,
                $data['file_path'] ?? null,
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE prescriptions
                SET diagnosis = ?, medications = ?, notes = ?, file_path = ?
                WHERE id = ?';

        return (bool) $this->execute(
            $sql,
            'ssssi',
            [
                $data['diagnosis'],
                $data['medications'],
                $data['notes'] ?? null,
                $data['file_path'] ?? null,
                $id,
            ]
        );
    }

    public function getByPatient(int $patientId): array
    {
        $sql = 'SELECT p.id, p.appointment_id, p.diagnosis, p.medications, p.notes, p.file_path, p.created_at,
                       a.appt_date,
                       du.name AS doctor_name
                FROM prescriptions p
                INNER JOIN appointments a ON a.id = p.appointment_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                INNER JOIN users du ON du.id = d.user_id
                WHERE a.patient_id = ?
                ORDER BY a.appt_date DESC';

        return $this->fetchAll($sql, 'i', [$patientId]);
    }

    public function countByPatient(int $patientId): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM prescriptions p INNER JOIN appointments a ON a.id = p.appointment_id WHERE a.patient_id = ?',
            'i',
            [$patientId]
        );

        return (int) ($row['total'] ?? 0);
    }

    public function findForDownload(int $appointmentId): ?array
    {
        $sql = 'SELECT p.id, p.file_path,
                       a.patient_id,
                       d.user_id AS doctor_user_id
                FROM prescriptions p
                INNER JOIN appointments a ON a.id = p.appointment_id
                INNER JOIN doctors d ON d.id = a.doctor_id
                WHERE p.appointment_id = ?
                LIMIT 1';

        return $this->fetchOne($sql, 'i', [$appointmentId]);
    }
}

