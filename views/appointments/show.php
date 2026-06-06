<?php
use core\Auth;
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$statusClass = [
  'pending' => 'warning',
  'confirmed' => 'info',
  'completed' => 'success',
  'cancelled' => 'danger',
];
$role = Auth::role();
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Appointment Details</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body">
          <p><strong>Patient:</strong> <?= e(displayName($appointment['patient_name'])) ?></p>
          <p><strong>Doctor:</strong> <?= e(displayName($appointment['doctor_name'])) ?> (<?= e($appointment['specialization_name']) ?>)</p>
          <p><strong>Date:</strong> <?= e(formatDate($appointment['appt_date'])) ?></p>
          <p><strong>Time:</strong> <?= e(formatTime($appointment['appt_time'])) ?></p>
          <p><strong>Status:</strong> <span class="badge badge-<?= e($statusClass[$appointment['status']] ?? 'secondary') ?>"><?= e($appointment['status']) ?></span></p>
          <p><strong>Reason:</strong> <?= e($appointment['reason'] ?? '-') ?></p>
          <p><strong>Doctor Notes:</strong> <?= e($appointment['doctor_notes'] ?? '-') ?></p>

          <?php if ($role === 'doctor' || $role === 'admin'): ?>
            <hr>
            <form method="post" action="<?= e(appUrl('appointments', 'updateStatus')) ?>">
              <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
              <input type="hidden" name="id" value="<?= e((string)$appointment['id']) ?>">
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label>Update Status</label>
                  <select class="form-control" name="status">
                    <?php foreach (['pending','confirmed','completed','cancelled'] as $status): ?>
                      <option value="<?= e($status) ?>" <?= $appointment['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group col-md-8">
                  <label>Doctor Notes</label>
                  <input class="form-control" name="doctor_notes" value="<?= e($appointment['doctor_notes'] ?? '') ?>">
                </div>
              </div>
              <button class="btn btn-primary" type="submit">Save Status</button>
            </form>
          <?php endif; ?>

          <?php if ($role === 'doctor' && $appointment['status'] === 'completed' && empty($appointment['prescription_id'])): ?>
            <a class="btn btn-success mt-3" href="<?= e(appUrl('prescriptions', 'create', ['appointment_id' => (int)$appointment['id']])) ?>">Add Prescription</a>
          <?php endif; ?>

          <?php if (!empty($appointment['prescription_id'])): ?>
            <a class="btn btn-outline-success mt-3" href="<?= e(appUrl('prescriptions', 'download', ['id' => (int)$appointment['id']])) ?>">Download Prescription</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>


