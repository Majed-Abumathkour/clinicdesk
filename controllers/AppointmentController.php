<?php

namespace controllers;

use core\Auth;
use core\Paginator;
use models\AppointmentModel;
use models\DoctorModel;
use models\PrescriptionModel;

class AppointmentController extends BaseController
{
    private AppointmentModel $appointmentModel;
    private DoctorModel $doctorModel;
    private PrescriptionModel $prescriptionModel;

    public function __construct()
    {
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
        $this->prescriptionModel = new PrescriptionModel();
    }

    public function indexAction(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $page = max(1, (int) ($_GET['p'] ?? 1));
        $role = Auth::role();
        $filters = [
            'status' => sanitize($_GET['status'] ?? 'all'),
            'date_from' => sanitize($_GET['date_from'] ?? ''),
            'date_to' => sanitize($_GET['date_to'] ?? ''),
            'doctor_id' => (int) ($_GET['doctor_id'] ?? 0),
            'patient_name' => sanitize($_GET['patient_name'] ?? ''),
        ];

        $rows = [];
        $total = 0;

        if ($role === 'patient') {
            $patientId = (int) Auth::currentUser()['id'];
            $rows = $this->appointmentModel->getByPatient($patientId, $page, $filters);
            $total = $this->appointmentModel->countFiltered('patient', $patientId, $filters);
        } elseif ($role === 'doctor') {
            $doctor = $this->doctorModel->findByUserId((int) Auth::currentUser()['id']);
            if (!$doctor) {
                setFlash('warning', 'Doctor profile is not configured yet.');
                $this->redirectTo('dashboard', 'index');
            }

            $doctorId = (int) $doctor['id'];
            $rows = $this->appointmentModel->getByDoctor($doctorId, $page, $filters);
            $total = $this->appointmentModel->countFiltered('doctor', $doctorId, $filters);
        } else {
            $rows = $this->appointmentModel->getAll($page, $filters);
            $total = $this->appointmentModel->countFiltered('admin', 0, $filters);
        }

        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);

        $this->render('appointments/index', [
            'pageTitle' => 'Appointments',
            'appointments' => $rows,
            'filters' => $filters,
            'paginator' => $paginator,
            'role' => $role,
            'doctors' => $this->doctorModel->getAll(),
        ]);
    }

    public function createAction(): void
    {
        Auth::requireRole('patient');

        $doctors = $this->doctorModel->getAll();
        $selectedDoctorId = (int) ($_GET['doctor_id'] ?? 0);
        $selectedDoctorDays = $selectedDoctorId > 0 ? $this->doctorModel->getAvailableDays($selectedDoctorId) : [];

        $this->render('appointments/create', [
            'pageTitle' => 'Book Appointment',
            'doctors' => $doctors,
            'selectedDoctorId' => $selectedDoctorId,
            'selectedDoctorDays' => $selectedDoctorDays,
            'timeSlots' => $this->timeSlots(),
        ]);
    }

    public function storeAction(): void
    {
        Auth::requireRole('patient');

        if (!$this->isPost()) {
            $this->redirectTo('appointments', 'create');
        }

        if (!$this->validateCsrfOrRedirect('appointments', 'create')) {
            return;
        }

        $doctorId = (int) ($_POST['doctor_id'] ?? 0);
        $date = sanitize($_POST['appt_date'] ?? '');
        $time = sanitize($_POST['appt_time'] ?? '');
        $reason = sanitize($_POST['reason'] ?? '');

        if ($doctorId <= 0 || $date === '' || $time === '') {
            setFlash('danger', 'Doctor, date, and time are required.');
            $this->redirectTo('appointments', 'create');
        }

        if ($date < date('Y-m-d')) {
            setFlash('danger', 'Appointment date cannot be in the past.');
            $this->redirectTo('appointments', 'create');
        }

        $doctorDays = $this->doctorModel->getAvailableDays($doctorId);
        $dayOfWeek = date('D', strtotime($date));
        if (!in_array($dayOfWeek, $doctorDays, true)) {
            setFlash('danger', 'Selected doctor is not available on that day.');
            $this->redirectTo('appointments', 'create', ['doctor_id' => $doctorId]);
        }

        if ($this->appointmentModel->hasConflict($doctorId, $date, $time)) {
            setFlash('danger', 'This slot is already booked, please choose another time.');
            $this->redirectTo('appointments', 'create', ['doctor_id' => $doctorId]);
        }

        $ok = $this->appointmentModel->book([
            'patient_id' => (int) Auth::currentUser()['id'],
            'doctor_id' => $doctorId,
            'appt_date' => $date,
            'appt_time' => $time,
            'reason' => $reason === '' ? null : $reason,
        ]);

        if ($ok) {
            setFlash('success', 'Appointment booked successfully.');
            $this->redirectTo('appointments', 'index');
        }

        setFlash('danger', 'Unable to book appointment now.');
        $this->redirectTo('appointments', 'create');
    }

    public function showAction(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $id = (int) ($_GET['id'] ?? 0);
        $appointment = $this->appointmentModel->findById($id);

        if (!$appointment) {
            setFlash('warning', 'Appointment not found.');
            $this->redirectTo('appointments', 'index');
        }

        $this->assertCanAccessAppointment($appointment);

        $this->render('appointments/show', [
            'pageTitle' => 'Appointment Details',
            'appointment' => $appointment,
        ]);
    }

    public function updateStatusAction(): void
    {
        Auth::requireRole('admin', 'doctor');

        if (!$this->isPost()) {
            $this->redirectTo('appointments', 'index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->validateCsrfOrRedirect('appointments', 'show', ['id' => $id])) {
            return;
        }

        $status = sanitize($_POST['status'] ?? '');
        $notes = sanitize($_POST['doctor_notes'] ?? '');

        $appointment = $this->appointmentModel->findById($id);
        if (!$appointment) {
            setFlash('warning', 'Appointment not found.');
            $this->redirectTo('appointments', 'index');
        }

        $this->assertCanAccessAppointment($appointment, true);

        if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            setFlash('danger', 'Invalid appointment status.');
            $this->redirectTo('appointments', 'show', ['id' => $id]);
        }

        $currentStatus = (string) ($appointment['status'] ?? '');
        if (!$this->isAllowedTransition(Auth::role(), $currentStatus, $status)) {
            setFlash('danger', 'Invalid status transition for this appointment.');
            $this->redirectTo('appointments', 'show', ['id' => $id]);
        }

        $this->appointmentModel->updateStatus($id, $status, $notes);
        setFlash('success', 'Appointment status updated.');
        $this->redirectTo('appointments', 'show', ['id' => $id]);
    }

    public function cancelAction(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        if (!$this->isPost()) {
            $this->redirectTo('appointments', 'index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->validateCsrfOrRedirect('appointments', 'index')) {
            return;
        }

        $role = Auth::role();
        if ($role === 'patient') {
            $ok = $this->appointmentModel->cancelByPatient($id, (int) Auth::currentUser()['id']);
            setFlash($ok ? 'success' : 'danger', $ok ? 'Appointment cancelled.' : 'Only pending appointments can be cancelled.');
            $this->redirectTo('appointments', 'index');
        }

        $appointment = $this->appointmentModel->findById($id);
        if (!$appointment) {
            setFlash('warning', 'Appointment not found.');
            $this->redirectTo('appointments', 'index');
        }

        $this->assertCanAccessAppointment($appointment, true);

        if (!$this->isAllowedTransition(Auth::role(), (string) ($appointment['status'] ?? ''), 'cancelled')) {
            setFlash('danger', 'This appointment cannot be cancelled from its current status.');
            $this->redirectTo('appointments', 'show', ['id' => $id]);
        }

        $this->appointmentModel->updateStatus($id, 'cancelled', sanitize($_POST['doctor_notes'] ?? ''));
        setFlash('success', 'Appointment cancelled.');
        $this->redirectTo('appointments', 'show', ['id' => $id]);
    }

    private function assertCanAccessAppointment(array $appointment, bool $doctorAdminAction = false): void
    {
        $role = Auth::role();
        $userId = (int) Auth::currentUser()['id'];

        if ($role === 'patient' && (int) $appointment['patient_id'] !== $userId) {
            abort403();
        }

        if ($role === 'doctor') {
            $doctor = $this->doctorModel->findByUserId($userId);
            if (!$doctor || (int) $doctor['id'] !== (int) $appointment['doctor_id']) {
                abort403();
            }

            if ($doctorAdminAction === false) {
                return;
            }
        }
    }

    private function timeSlots(): array
    {
        return [
            '09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00',
            '12:00:00', '12:30:00', '13:00:00', '13:30:00', '14:00:00', '14:30:00',
            '15:00:00', '15:30:00', '16:00:00',
        ];
    }

    private function isAllowedTransition(string $role, string $currentStatus, string $targetStatus): bool
    {
        if ($role === 'admin') {
            return true;
        }

        if ($currentStatus === $targetStatus) {
            return true;
        }

        if ($role !== 'doctor') {
            return false;
        }

        return match ($currentStatus) {
            'pending' => in_array($targetStatus, ['confirmed', 'cancelled'], true),
            'confirmed' => in_array($targetStatus, ['completed', 'cancelled'], true),
            default => false,
        };
    }
}

