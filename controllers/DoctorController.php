<?php

namespace controllers;

use core\Auth;
use core\Paginator;
use models\DoctorModel;
use models\SpecializationModel;
use models\UserModel;
use RuntimeException;
use Throwable;

class DoctorController extends BaseController
{
    private DoctorModel $doctorModel;
    private SpecializationModel $specializationModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->doctorModel = new DoctorModel();
        $this->specializationModel = new SpecializationModel();
        $this->userModel = new UserModel();
    }

    public function indexAction(): void
    {
        Auth::requireRole('admin', 'doctor');

        $role = Auth::role();
        $search = sanitize($_GET['search'] ?? '');

        if ($role === 'doctor') {
            $doctor = $this->doctorModel->findByUserId((int) Auth::currentUser()['id']);
            $this->render('doctors/index', [
                'pageTitle' => 'Doctor Profile',
                'doctors' => $doctor ? [$doctor] : [],
                'paginator' => new Paginator($doctor ? 1 : 0, ITEMS_PER_PAGE, 1),
                'isAdmin' => false,
                'search' => $search,
            ]);
            return;
        }

        $page = max(1, (int) ($_GET['p'] ?? 1));
        $total = $this->doctorModel->countAll($search);
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);

        $this->render('doctors/index', [
            'pageTitle' => 'Doctors',
            'doctors' => $this->doctorModel->getAllPaginated($paginator->currentPage(), $search),
            'paginator' => $paginator,
            'isAdmin' => true,
            'search' => $search,
        ]);
    }

    public function createAction(): void
    {
        Auth::requireRole('admin');
        setFlash('info', 'Create doctor accounts from Users > Create User with role doctor.');
        $this->redirectTo('users', 'create');
    }

    public function storeAction(): void
    {
        Auth::requireRole('admin');
        $this->redirectTo('users', 'create');
    }

    public function editAction(): void
    {
        Auth::requireRole('admin', 'doctor');

        $doctor = null;
        if (Auth::role() === 'doctor') {
            $doctor = $this->doctorModel->findByUserId((int) Auth::currentUser()['id']);
            if (!$doctor) {
                setFlash('warning', 'Doctor profile not found.');
                $this->redirectTo('dashboard', 'index');
            }
        } else {
            $doctorId = (int) ($_GET['id'] ?? 0);
            $doctor = $this->doctorModel->findById($doctorId);
            if (!$doctor) {
                setFlash('warning', 'Doctor record not found.');
                $this->redirectTo('doctors', 'index');
            }
        }

        $this->render('doctors/edit', [
            'pageTitle' => 'Edit Doctor',
            'doctor' => $doctor,
            'specializations' => $this->specializationModel->getAll(),
            'isAdmin' => Auth::role() === 'admin',
        ]);
    }

    public function updateAction(): void
    {
        Auth::requireRole('admin', 'doctor');

        if (!$this->isPost()) {
            $this->redirectTo('doctors', 'index');
        }

        $doctorId = (int) ($_POST['id'] ?? 0);
        if (!$this->validateCsrfOrRedirect('doctors', 'index')) {
            return;
        }

        $doctor = $this->doctorModel->findById($doctorId);
        if (!$doctor) {
            setFlash('warning', 'Doctor record not found.');
            $this->redirectTo('doctors', 'index');
        }

        if (Auth::role() === 'doctor' && (int) $doctor['user_id'] !== (int) Auth::currentUser()['id']) {
            abort403();
        }

        $specializationId = (int) ($_POST['specialization_id'] ?? $doctor['specialization_id']);
        $bio = sanitize($_POST['bio'] ?? '');
        $fee = (float) ($_POST['consultation_fee'] ?? $doctor['consultation_fee']);
        $days = $_POST['available_days'] ?? explode(',', (string) $doctor['available_days']);
        $availableDays = implode(',', array_map('trim', (array) $days));

        if ($availableDays === '') {
            $availableDays = 'Sun,Mon,Tue,Wed,Thu';
        }

        try {
            $this->doctorModel->update($doctorId, [
                'specialization_id' => $specializationId,
                'bio' => $bio === '' ? null : $bio,
                'consultation_fee' => $fee,
                'available_days' => $availableDays,
            ]);

            if (!empty($_FILES['photo']) && (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $photoPath = $this->uploadImage(
                    $_FILES['photo'],
                    DOCTOR_PHOTO_UPLOAD_DIR,
                    'public/uploads/doctor_photos',
                    'doctor',
                    MAX_DOCTOR_PHOTO_SIZE
                );

                $user = $this->userModel->findById((int) $doctor['user_id']);
                if ($user) {
                    $oldPhotoPath = (string) ($user['avatar'] ?? '');

                    $this->userModel->update((int) $user['id'], [
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'avatar' => $photoPath,
                        'is_active' => (int) $user['is_active'],
                    ]);

                    $this->deleteFileIfExists($oldPhotoPath, $photoPath);
                }
            }

            setFlash('success', 'Doctor record updated successfully.');
        } catch (Throwable $e) {
            setFlash('danger', 'Unable to update doctor record right now.');
        }

        $this->redirectTo('doctors', 'edit', ['id' => $doctorId]);
    }

    public function specializationsAction(): void
    {
        Auth::requireRole('admin');

        $this->render('doctors/specializations', [
            'pageTitle' => 'Specializations',
            'specializations' => $this->specializationModel->getAll(),
        ]);
    }

    public function addSpecializationAction(): void
    {
        Auth::requireRole('admin');

        if (!$this->isPost()) {
            $this->redirectTo('doctors', 'specializations');
        }

        if (!$this->validateCsrfOrRedirect('doctors', 'specializations')) {
            return;
        }

        $name = sanitize($_POST['name'] ?? '');
        if ($name === '') {
            setFlash('danger', 'Specialization name is required.');
            $this->redirectTo('doctors', 'specializations');
        }

        try {
            $this->specializationModel->create($name);
            setFlash('success', 'Specialization added.');
        } catch (Throwable $e) {
            setFlash('danger', 'Unable to add specialization (it may already exist).');
        }

        $this->redirectTo('doctors', 'specializations');
    }

    public function deleteSpecializationAction(): void
    {
        Auth::requireRole('admin');

        if (!$this->isPost()) {
            $this->redirectTo('doctors', 'specializations');
        }

        if (!$this->validateCsrfOrRedirect('doctors', 'specializations')) {
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if (!$this->specializationModel->isSafeToDelete($id)) {
            setFlash('danger', 'Cannot delete this specialization because doctors are using it.');
            $this->redirectTo('doctors', 'specializations');
        }

        $this->specializationModel->delete($id);
        setFlash('success', 'Specialization deleted.');
        $this->redirectTo('doctors', 'specializations');
    }

    private function deleteFileIfExists(string $oldRelativePath, string $newRelativePath): void
    {
        if ($oldRelativePath === '' || $oldRelativePath === $newRelativePath) {
            return;
        }

        $oldAbsolutePath = __DIR__ . '/../' . $oldRelativePath;
        if (is_file($oldAbsolutePath)) {
            @unlink($oldAbsolutePath);
        }
    }

    private function uploadImage(array $file, string $targetDir, string $relativeDir, string $prefix, int $maxSize): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);

        if ($size > $maxSize) {
            throw new RuntimeException('Image exceeds maximum allowed size.');
        }

        $info = @getimagesize($tmp);
        if ($info === false) {
            throw new RuntimeException('Invalid image file.');
        }

        $mime = $info['mime'] ?? '';
        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => throw new RuntimeException('Only JPEG and PNG images are allowed.'),
        };

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $filename = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
        $absolutePath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($tmp, $absolutePath)) {
            throw new RuntimeException('Failed to store uploaded image.');
        }

        return $relativeDir . '/' . $filename;
    }
}

