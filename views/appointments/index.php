<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$baseUrl = appUrl('appointments', 'index', [
  'status' => $filters['status'],
  'date_from' => $filters['date_from'],
  'date_to' => $filters['date_to'],
  'doctor_id' => $filters['doctor_id'],
  'patient_name' => $filters['patient_name']
]);

$statusClass = [
  'pending' => 'warning',
  'confirmed' => 'info',
  'completed' => 'success',
  'cancelled' => 'danger',
];
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Appointments</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="card">
        <div class="card-body">
          <form method="get" class="form-row mb-3">
            <input type="hidden" name="page" value="appointments">
            <input type="hidden" name="action" value="index">

            <div class="col-md-2 mb-2">
              <select name="status" class="form-control">
                <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>All Status</option>
                <?php foreach (['pending','confirmed','completed','cancelled'] as $status): ?>
                  <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <?php if ($role === 'admin'): ?>
              <div class="col-md-3 mb-2">
                <select name="doctor_id" class="form-control">
                  <option value="0">All Doctors</option>
                  <?php foreach ($doctors as $doctor): ?>
                    <option value="<?= e((string)$doctor['id']) ?>" <?= (int)$filters['doctor_id'] === (int)$doctor['id'] ? 'selected' : '' ?>><?= e(displayName($doctor['name'])) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2 mb-2"><input class="form-control" name="patient_name" value="<?= e($filters['patient_name']) ?>" placeholder="Patient name"></div>
            <?php endif; ?>

            <div class="col-md-2 mb-2"><input type="date" class="form-control" name="date_from" value="<?= e($filters['date_from']) ?>"></div>
            <div class="col-md-2 mb-2"><input type="date" class="form-control" name="date_to" value="<?= e($filters['date_to']) ?>"></div>
            <div class="col-md-1 mb-2"><button class="btn btn-secondary btn-block" type="submit">Filter</button></div>
            <?php if ($role === 'patient'): ?>
              <div class="col-md-2 mb-2"><a class="btn btn-primary btn-block" href="<?= e(appUrl('appointments', 'create')) ?>">Book New</a></div>
            <?php endif; ?>
          </form>

          <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 datatable">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Time</th>
                  <?php if ($role !== 'patient'): ?><th>Patient</th><?php endif; ?>
                  <?php if ($role !== 'doctor'): ?><th>Doctor</th><?php endif; ?>
                  <th>Status</th>
                  <th>Reason</th>
                  <th width="270">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($appointments as $appt): ?>
                  <tr>
                    <td><?= e(formatDate($appt['appt_date'])) ?></td>
                    <td><?= e(formatTime($appt['appt_time'])) ?></td>
                    <?php if ($role !== 'patient'): ?><td><?= e(displayName($appt['patient_name'] ?? '')) ?></td><?php endif; ?>
                    <?php if ($role !== 'doctor'): ?><td><?= e(displayName($appt['doctor_name'] ?? '')) ?></td><?php endif; ?>
                    <td><span class="badge badge-<?= e($statusClass[$appt['status']] ?? 'secondary') ?>"><?= e($appt['status']) ?></span></td>
                    <td><?= e($appt['reason'] ?? '-') ?></td>
                    <td>
                      <a class="btn btn-sm btn-info" href="<?= e(appUrl('appointments', 'show', ['id' => (int)$appt['id']])) ?>">Details</a>

                      <?php if ($role === 'patient' && $appt['status'] === 'pending'): ?>
                        <form method="post" action="<?= e(appUrl('appointments', 'cancel')) ?>" class="d-inline">
                          <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
                          <input type="hidden" name="id" value="<?= e((string)$appt['id']) ?>">
                          <button class="btn btn-sm btn-danger" type="submit">Cancel</button>
                        </form>
                      <?php endif; ?>

                      <?php if (($role === 'doctor' || $role === 'admin') && in_array($appt['status'], ['pending','confirmed'], true)): ?>
                        <form method="post" action="<?= e(appUrl('appointments', 'updateStatus')) ?>" class="d-inline">
                          <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
                          <input type="hidden" name="id" value="<?= e((string)$appt['id']) ?>">
                          <input type="hidden" name="status" value="cancelled">
                          <button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button>
                        </form>
                      <?php endif; ?>

                      <?php if ($role === 'patient' && $appt['status'] === 'completed' && !empty($appt['prescription_id'])): ?>
                        <a class="btn btn-sm btn-success" href="<?= e(appUrl('prescriptions', 'download', ['id' => (int)$appt['id']])) ?>">Prescription</a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <?php require __DIR__ . '/../partials/pagination.php'; ?>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>


