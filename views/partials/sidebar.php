<?php

$role = core\Auth::role();
$currentPage = currentPage();
$currentAction = currentAction();

$isActiveLink = static function (array $link) use ($currentPage, $currentAction): bool {
    if ($currentPage !== $link['page']) {
        return false;
    }

    if ($link['page'] === 'users') {
        $profileActions = ['profile', 'updateProfile'];
        return $link['action'] === 'profile'
            ? in_array($currentAction, $profileActions, true)
            : !in_array($currentAction, $profileActions, true);
    }

    if ($link['page'] === 'doctors') {
        $specializationActions = ['specializations', 'addSpecialization', 'deleteSpecialization'];
        return $link['action'] === 'specializations'
            ? in_array($currentAction, $specializationActions, true)
            : !in_array($currentAction, $specializationActions, true);
    }

    if ($link['page'] === 'appointments') {
        return $link['action'] === 'create'
            ? $currentAction === 'create'
            : $currentAction !== 'create';
    }

    return $currentAction === $link['action'];
};

$links = [
    ['label' => 'Dashboard', 'page' => 'dashboard', 'action' => 'index', 'roles' => ['admin', 'doctor', 'patient'], 'icon' => 'fas fa-tachometer-alt'],
    ['label' => 'My Profile', 'page' => 'users', 'action' => 'profile', 'roles' => ['admin', 'doctor', 'patient'], 'icon' => 'fas fa-id-card'],
    ['label' => 'Users', 'page' => 'users', 'action' => 'index', 'roles' => ['admin'], 'icon' => 'fas fa-users'],
    ['label' => 'Doctors', 'page' => 'doctors', 'action' => 'index', 'roles' => ['admin', 'doctor'], 'icon' => 'fas fa-user-md'],
    ['label' => 'Specializations', 'page' => 'doctors', 'action' => 'specializations', 'roles' => ['admin'], 'icon' => 'fas fa-stethoscope'],
    ['label' => 'Appointments', 'page' => 'appointments', 'action' => 'index', 'roles' => ['admin', 'doctor', 'patient'], 'icon' => 'far fa-calendar-alt'],
    ['label' => 'Book Appointment', 'page' => 'appointments', 'action' => 'create', 'roles' => ['patient'], 'icon' => 'fas fa-calendar-plus'],
    ['label' => 'Prescriptions', 'page' => 'prescriptions', 'action' => 'index', 'roles' => ['patient'], 'icon' => 'fas fa-file-medical'],
    ['label' => 'Reports', 'page' => 'reports', 'action' => 'index', 'roles' => ['admin'], 'icon' => 'fas fa-file-csv'],
];
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="<?= e(appUrl('dashboard', 'index')) ?>" class="brand-link">
    <span class="brand-text font-weight-light ml-2"><?= e(APP_NAME) ?></span>
  </a>

  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="info">
        <span class="d-block text-white"><?= e(displayName(core\Auth::currentUser()['name'] ?? '')) ?></span>
        <small class="text-muted text-uppercase"><?= e($role) ?></small>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <?php foreach ($links as $link): ?>
          <?php if (!in_array($role, $link['roles'], true)) { continue; } ?>
          <?php $active = $isActiveLink($link) ? 'active' : ''; ?>
          <li class="nav-item">
            <a href="<?= e(appUrl($link['page'], $link['action'])) ?>" class="nav-link <?= e($active) ?>">
              <i class="nav-icon <?= e($link['icon']) ?>"></i>
              <p><?= e($link['label']) ?></p>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</aside>


