<?php

namespace controllers;

use core\Auth;
use models\AppointmentModel;
use models\DoctorModel;

class ReportController extends BaseController
{
    public function indexAction(): void
    {
        Auth::requireRole('admin');

        $appointmentModel = new AppointmentModel();
        $doctorModel = new DoctorModel();

        $filters = [
            'start_date' => sanitize($_GET['start_date'] ?? ''),
            'end_date' => sanitize($_GET['end_date'] ?? ''),
            'doctor_id' => (int) ($_GET['doctor_id'] ?? 0),
            'status' => sanitize($_GET['status'] ?? ''),
        ];

        $rows = [];
        $summary = [];

        if ($filters['start_date'] !== '' || $filters['end_date'] !== '' || $filters['doctor_id'] > 0 || $filters['status'] !== '') {
            if ($filters['start_date'] === '' || $filters['end_date'] === '') {
                setFlash('danger', 'Start date and end date are required for reports.');
                $this->redirectTo('reports', 'index');
            }

            if ($filters['start_date'] > $filters['end_date']) {
                setFlash('danger', 'Start date must be less than or equal to end date.');
                $this->redirectTo('reports', 'index');
            }

            $rows = $appointmentModel->getReportRows($filters);
            $summary = $appointmentModel->summarizeStatuses($rows);

            if (($_GET['export'] ?? '') === 'csv') {
                $this->streamCsv($rows);
            }
        }

        $this->render('reports/index', [
            'pageTitle' => 'Appointment Reports',
            'doctors' => $doctorModel->getAll(),
            'filters' => $filters,
            'rows' => $rows,
            'summary' => $summary,
        ]);
    }

    private function streamCsv(array $rows): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="appointments_report.csv"');

        $out = fopen('php://output', 'wb');
        fputcsv($out, ['Patient Name', 'Doctor Name', 'Specialization', 'Date', 'Time', 'Status', 'Reason']);

        foreach ($rows as $row) {
            fputcsv($out, [
                displayName($row['patient_name'] ?? ''),
                displayName($row['doctor_name'] ?? ''),
                $row['specialization_name'] ?? '',
                $row['appt_date'] ?? '',
                $row['appt_time'] ?? '',
                $row['status'] ?? '',
                $row['reason'] ?? '',
            ]);
        }

        fclose($out);
        exit;
    }
}


