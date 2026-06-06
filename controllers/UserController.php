<?php

namespace controllers;

use core\Auth;
use core\Paginator;
use models\DoctorModel;
use models\SpecializationModel;
use models\UserModel;
use RuntimeException;
use Throwable;

class UserController extends BaseController
{
    private UserModel $userModel;
    private DoctorModel $doctorModel;
    private SpecializationModel $specializationModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->doctorModel = new DoctorModel();
        $this->specializationModel = new SpecializationModel();
    }

    public function indexAction(): void
    {
        Auth::requireRole('admin');

        $page = max(1, (int) ($_GET['p'] ?? 1));
        $role = sanitize($_GET['role'] ?? '');
        $search = sanitize($_GET['search'] ?? '');

        $total = $this->userModel->countAll($role, $search);
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);

        $this->render('users/index', [
            'pageTitle' => 'Users',
            'users' => $this->userModel->getAllPaginated($paginator->currentPage(), $role, $search),
            'paginator' => $paginator,
            'filters' => ['role' => $role, 'search' => $search],
        ]);
    }

    public function createAction(): void
    {
        Auth::requireRole('admin');

        $this->render('users/create', [
            'pageTitle' => 'Create User',
            'specializations' => $this->specializationModel->getAll(),
        ]);
    }

    public function storeAction(): void
    {
        Auth::requireRole('admin');

        if (!$this->isPost()) {
            $this->redirectTo('users', 'index');
        }

        if (!$this->validateCsrfOrRedirect('users', 'create')) {
            return;
        }

        $name = sanitize($_POST['name'] ?? '');
        $email = filter_var(sanitize($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');
        $role = sanitize($_POST['role'] ?? 'patient');
        $phone = sanitize($_POST['phone'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $email === '' || $password === '') {
            setFlash('danger', 'Name, email, and password are required.');
            $this->redirectTo('users', 'create');
        }

        $this->rejectInvalidName($name, 'users', 'create');

        if (!in_array($role, ['admin', 'doctor', 'patient'], true)) {
            setFlash('danger', 'Invalid role selected.');
            $this->redirectTo('users', 'create');
        }

        try {
            $avatarPath = null;
            if (!empty($_FILES['avatar']) && (int) ($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $dir = $role === 'doctor' ? DOCTOR_PHOTO_UPLOAD_DIR : AVATAR_UPLOAD_DIR;
                $relativeDir = $role === 'doctor' ? 'public/uploads/doctor_photos' : 'public/uploads/avatars';
                $avatarPath = $this->uploadImage($_FILES['avatar'], $dir, $relativeDir, 'user', MAX_AVATAR_SIZE);
            }

            $userId = $this->userModel->create([
                'name' => $name,
                'email' => (string) $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => $role,
                'phone' => $phone === '' ? null : $phone,
                'avatar' => $avatarPath,
                'is_active' => $isActive,
            ]);

            if ($role === 'doctor') {
                $specializationId = (int) ($_POST['specialization_id'] ?? 0);
                $fee = (float) ($_POST['consultation_fee'] ?? 0);
                $bio = sanitize($_POST['bio'] ?? '');
                $days = $_POST['available_days'] ?? [];
                $availableDays = implode(',', array_map('trim', (array) $days));

                if ($specializationId <= 0) {
                    throw new RuntimeException('Doctor specialization is required.');
                }

                if ($availableDays === '') {
                    $availableDays = 'Sun,Mon,Tue,Wed,Thu';
                }

                $this->doctorModel->create([
                    'user_id' => $userId,
                    'specialization_id' => $specializationId,
                    'bio' => $bio === '' ? null : $bio,
                    'consultation_fee' => $fee,
                    'available_days' => $availableDays,
                ]);
            }

            setFlash('success', 'User created successfully.');
        } catch (Throwable $e) {
            setFlash('danger', 'Unable to create user. Ensure email is unique and required fields are valid.');
        }

        $this->redirectTo('users', 'index');
    }

    public function editAction(): void
    {
        Auth::requireRole('admin');

        $id = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->findById($id);

        if (!$user) {
            setFlash('warning', 'User not found.');
            $this->redirectTo('users', 'index');
        }

        $doctor = null;
        if (($user['role'] ?? '') === 'doctor') {
            $doctor = $this->doctorModel->findByUserId((int) $user['id']);
        }

        $this->render('users/edit', [
            'pageTitle' => 'Edit User',
            'user' => $user,
            'doctor' => $doctor,
            'specializations' => $this->specializationModel->getAll(),
        ]);
    }

    public function updateAction(): void
    {
        Auth::requireRole('admin');

        if (!$this->isPost()) {
            $this->redirectTo('users', 'index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->validateCsrfOrRedirect('users', 'edit', ['id' => $id])) {
            return;
        }

        $user = $this->userModel->findById($id);
        if (!$user) {
            setFlash('warning', 'User not found.');
            $this->redirectTo('users', 'index');
        }

        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $avatarPath = $user['avatar'];

        if ($name === '') {
            setFlash('danger', 'Name is required.');
            $this->redirectTo('users', 'edit', ['id' => $id]);
        }

        $this->rejectInvalidName($name, 'users', 'edit', ['id' => $id]);

        if ((int) Auth::currentUser()['id'] === $id && $isActive === 0) {
            setFlash('danger', 'You cannot deactivate your own account.');
            $this->redirectTo('users', 'edit', ['id' => $id]);
        }

        try {
            if (!empty($_FILES['avatar']) && (int) ($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $dir = ($user['role'] ?? '') === 'doctor' ? DOCTOR_PHOTO_UPLOAD_DIR : AVATAR_UPLOAD_DIR;
                $relativeDir = ($user['role'] ?? '') === 'doctor' ? 'public/uploads/doctor_photos' : 'public/uploads/avatars';
                $avatarPath = $this->uploadImage($_FILES['avatar'], $dir, $relativeDir, 'user', MAX_AVATAR_SIZE);
                $this->deleteFileIfExists((string) ($user['avatar'] ?? ''), $avatarPath);
            }

            $this->userModel->update($id, [
                'name' => $name,
                'phone' => $phone === '' ? null : $phone,
                'avatar' => $avatarPath,
                'is_active' => $isActive,
            ]);

            if (($user['role'] ?? '') === 'doctor') {
                $specializationId = (int) ($_POST['specialization_id'] ?? 0);
                $fee = (float) ($_POST['consultation_fee'] ?? 0);
                $bio = sanitize($_POST['bio'] ?? '');
                $days = $_POST['available_days'] ?? [];
                $availableDays = implode(',', array_map('trim', (array) $days));
                if ($availableDays === '') {
                    $availableDays = 'Sun,Mon,Tue,Wed,Thu';
                }

                $doctor = $this->doctorModel->findByUserId($id);
                $doctorData = [
                    'specialization_id' => $specializationId,
                    'bio' => $bio === '' ? null : $bio,
                    'consultation_fee' => $fee,
                    'available_days' => $availableDays,
                ];

                if ($doctor) {
                    $this->doctorModel->update((int) $doctor['id'], $doctorData);
                } elseif ($specializationId > 0) {
                    $doctorData['user_id'] = $id;
                    $this->doctorModel->create($doctorData);
                }
            }

            setFlash('success', 'User updated successfully.');
        } catch (Throwable $e) {
            setFlash('danger', 'Unable to update user right now.');
        }

        $this->redirectTo('users', 'edit', ['id' => $id]);
    }

    public function toggleAction(): void
    {
        Auth::requireRole('admin');

        if (!$this->isPost()) {
            $this->redirectTo('users', 'index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->validateCsrfOrRedirect('users', 'index')) {
            return;
        }

        if ((int) Auth::currentUser()['id'] === $id) {
            setFlash('danger', 'You cannot deactivate your own account.');
            $this->redirectTo('users', 'index');
        }

        $this->userModel->toggleActive($id);
        setFlash('success', 'Account status updated.');
        $this->redirectTo('users', 'index');
    }

    public function changePasswordAction(): void
    {
        Auth::requireRole('admin');

        if (!$this->isPost()) {
            $this->redirectTo('users', 'index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if (!$this->validateCsrfOrRedirect('users', 'edit', ['id' => $id])) {
            return;
        }

        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if (strlen($newPassword) < 8) {
            setFlash('danger', 'Password must be at least 8 characters.');
            $this->redirectTo('users', 'edit', ['id' => $id]);
        }

        if ($newPassword !== $confirmPassword) {
            setFlash('danger', 'Password confirmation does not match.');
            $this->redirectTo('users', 'edit', ['id' => $id]);
        }

        $this->userModel->updatePassword($id, password_hash($newPassword, PASSWORD_BCRYPT));
        setFlash('success', 'Password updated successfully.');
        $this->redirectTo('users', 'edit', ['id' => $id]);
    }

    public function profileAction(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $user = $this->userModel->findById((int) Auth::currentUser()['id']);
        if (!$user) {
            setFlash('warning', 'Profile not found.');
            $this->redirectTo('auth', 'login');
        }

        $this->render('users/profile', [
            'pageTitle' => 'My Profile',
            'user' => $user,
        ]);
    }

    public function updateProfileAction(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        if (!$this->isPost()) {
            $this->redirectTo('users', 'profile');
        }

        if (!$this->validateCsrfOrRedirect('users', 'profile')) {
            return;
        }

        $userId = (int) Auth::currentUser()['id'];
        $user = $this->userModel->findById($userId);
        if (!$user) {
            setFlash('warning', 'Profile not found.');
            $this->redirectTo('auth', 'login');
        }

        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $avatarPath = $user['avatar'];

        if ($name === '') {
            setFlash('danger', 'Name is required.');
            $this->redirectTo('users', 'profile');
        }

        $this->rejectInvalidName($name, 'users', 'profile');

        try {
            if (!empty($_FILES['avatar']) && (int) ($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $dir = ($user['role'] ?? '') === 'doctor' ? DOCTOR_PHOTO_UPLOAD_DIR : AVATAR_UPLOAD_DIR;
                $relativeDir = ($user['role'] ?? '') === 'doctor' ? 'public/uploads/doctor_photos' : 'public/uploads/avatars';
                $avatarPath = $this->uploadImage($_FILES['avatar'], $dir, $relativeDir, 'profile', MAX_AVATAR_SIZE);
                $this->deleteFileIfExists((string) ($user['avatar'] ?? ''), $avatarPath);
            }

            $this->userModel->update($userId, [
                'name' => $name,
                'phone' => $phone === '' ? null : $phone,
                'avatar' => $avatarPath,
                'is_active' => (int) $user['is_active'],
            ]);

            setFlash('success', 'Profile updated successfully.');
        } catch (Throwable $e) {
            setFlash('danger', 'Unable to update your profile right now.');
        }

        $this->redirectTo('users', 'profile');
    }

    private function rejectInvalidName(string $name, string $page, string $action, array $query = []): void
    {
        if (!containsHtmlTags($name)) {
            return;
        }

        setFlash('danger', 'Name cannot contain HTML tags.');
        $this->redirectTo($page, $action, $query);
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
}

