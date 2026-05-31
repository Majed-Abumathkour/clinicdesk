<?php

namespace controllers;

use core\Auth;
use finfo;
use models\AppointmentModel;
use models\DoctorModel;
use models\PrescriptionModel;
use RuntimeException;
use Throwable;

class PrescriptionController extends BaseController
{
    private PrescriptionModel $prescriptionModel;
    private AppointmentModel $appointmentModel;
    private DoctorModel $doctorModel;

    public function __construct()
    {
        $this->prescriptionModel = new PrescriptionModel();
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel = new DoctorModel();
    }

    public function indexAction(): void
    {
        Auth::requireRole('patient');

        $patientId = (int) Auth::currentUser()['id'];
        $this->render('prescriptions/index', [
            'pageTitle' => 'My Prescriptions',
            'prescriptions' => $this->prescriptionModel->getByPatient($patientId),
        ]);
    }

    public function createAction(): void
    {
        Auth::requireRole('doctor');

        $appointmentId = (int) ($_GET['appointment_id'] ?? 0);
        $appointment = $this->appointmentModel->findById($appointmentId);

        if (!$appointment) {
            setFlash('warning', 'Appointment not found.');
            $this->redirectTo('appointments', 'index');
        }

        $doctor = $this->doctorModel->findByUserId((int) Auth::currentUser()['id']);
        if (!$doctor || (int) $doctor['id'] !== (int) $appointment['doctor_id']) {
            abort403();
        }

        if ((string) $appointment['status'] !== 'completed') {
            setFlash('danger', 'Prescription can be added only for completed appointments.');
            $this->redirectTo('appointments', 'show', ['id' => $appointmentId]);
        }

        if ($this->prescriptionModel->findByAppointmentId($appointmentId)) {
            setFlash('danger', 'A prescription already exists for this appointment.');
            $this->redirectTo('appointments', 'show', ['id' => $appointmentId]);
        }

        $this->render('prescriptions/create', [
            'pageTitle' => 'Add Prescription',
            'appointment' => $appointment,
        ]);
    }

    public function storeAction(): void
    {
        Auth::requireRole('doctor');

        if (!$this->isPost()) {
            $this->redirectTo('appointments', 'index');
        }

        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        if (!$this->validateCsrfOrRedirect('prescriptions', 'create', ['appointment_id' => $appointmentId])) {
            return;
        }

        $appointment = $this->appointmentModel->findById($appointmentId);
        if (!$appointment) {
            setFlash('warning', 'Appointment not found.');
            $this->redirectTo('appointments', 'index');
        }

        $doctor = $this->doctorModel->findByUserId((int) Auth::currentUser()['id']);
        if (!$doctor || (int) $doctor['id'] !== (int) $appointment['doctor_id']) {
            abort403();
        }

        if ((string) $appointment['status'] !== 'completed') {
            setFlash('danger', 'Prescription can be added only for completed appointments.');
            $this->redirectTo('appointments', 'show', ['id' => $appointmentId]);
        }

        if ($this->prescriptionModel->findByAppointmentId($appointmentId)) {
            setFlash('danger', 'A prescription already exists for this appointment.');
            $this->redirectTo('appointments', 'show', ['id' => $appointmentId]);
        }

        $diagnosis = sanitize($_POST['diagnosis'] ?? '');
        $medications = sanitize($_POST['medications'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');

        if ($diagnosis === '' || $medications === '') {
            setFlash('danger', 'Diagnosis and medications are required.');
            $this->redirectTo('prescriptions', 'create', ['appointment_id' => $appointmentId]);
        }

        try {
            $filePath = null;
            if (!empty($_FILES['prescription_file']) && (int) ($_FILES['prescription_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $filePath = $this->uploadPdf($_FILES['prescription_file'], $appointmentId);
            }

            $this->prescriptionModel->create([
                'appointment_id' => $appointmentId,
                'diagnosis' => $diagnosis,
                'medications' => $medications,
                'notes' => $notes === '' ? null : $notes,
                'file_path' => $filePath,
            ]);

            setFlash('success', 'Prescription added successfully.');
        } catch (Throwable $e) {
            setFlash('danger', 'Unable to save prescription. Check file type and size.');
        }

        $this->redirectTo('appointments', 'show', ['id' => $appointmentId]);
    }

    public function downloadAction(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $appointmentId = (int) ($_GET['id'] ?? 0);
        $record = $this->prescriptionModel->findForDownload($appointmentId);

        if (!$record || empty($record['file_path'])) {
            setFlash('danger', 'Prescription file not found.');
            $this->redirectTo('appointments', 'index');
        }

        $user = Auth::currentUser();
        $role = Auth::role();

        if ($role === 'patient' && (int) $record['patient_id'] !== (int) $user['id']) {
            abort403();
        }

        if ($role === 'doctor' && (int) $record['doctor_user_id'] !== (int) $user['id']) {
            abort403();
        }

        $absolute = __DIR__ . '/../' . $record['file_path'];
        if (!is_file($absolute)) {
            setFlash('danger', 'Prescription file is missing from disk.');
            $this->redirectTo('appointments', 'index');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription.pdf"');
        header('Content-Length: ' . (string) filesize($absolute));
        readfile($absolute);
        exit;
    }

    private function uploadPdf(array $file, int $appointmentId): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);

        if ($size > MAX_PRESCRIPTION_SIZE) {
            throw new RuntimeException('PDF exceeds maximum allowed size.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmp);
        if ($mime !== 'application/pdf') {
            throw new RuntimeException('Only PDF files are allowed.');
        }

        if (!is_dir(PRESCRIPTION_UPLOAD_DIR)) {
            mkdir(PRESCRIPTION_UPLOAD_DIR, 0777, true);
        }

        $filename = 'prescription_' . $appointmentId . '_' . time() . '.pdf';
        $absolutePath = rtrim(PRESCRIPTION_UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($tmp, $absolutePath)) {
            throw new RuntimeException('Failed to store PDF file.');
        }

        return 'public/uploads/prescriptions/' . $filename;
    }
}

