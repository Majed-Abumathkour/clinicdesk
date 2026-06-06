<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Book Appointment</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body">
          <form method="post" action="<?= e(appUrl('appointments', 'store')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">

            <div class="form-row">
              <div class="form-group col-md-4">
                <label>Doctor</label>
                <select class="form-control" name="doctor_id" id="doctorSelect" required>
                  <option value="">Choose...</option>
                  <?php foreach ($doctors as $doctor): ?>
                    <option value="<?= e((string)$doctor['id']) ?>" <?= (int)$selectedDoctorId === (int)$doctor['id'] ? 'selected' : '' ?>>
                      <?= e(displayName($doctor['name'])) ?> (<?= e($doctor['specialization_name']) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group col-md-3"><label>Date</label><input type="date" class="form-control" name="appt_date" required></div>
              <div class="form-group col-md-3"><label>Time Slot</label>
                <select class="form-control" name="appt_time" required>
                  <option value="">Choose...</option>
                  <?php foreach ($timeSlots as $slot): ?>
                    <option value="<?= e($slot) ?>"><?= e(substr($slot, 0, 5)) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label>Reason</label>
              <input class="form-control" name="reason" maxlength="255" placeholder="Short reason for appointment">
            </div>

            <?php if (!empty($selectedDoctorDays)): ?>
              <div class="alert alert-info">Selected doctor available days: <?= e(implode(', ', $selectedDoctorDays)) ?></div>
            <?php endif; ?>

            <button class="btn btn-primary" type="submit">Book Appointment</button>
            <a class="btn btn-secondary" href="<?= e(appUrl('appointments', 'index')) ?>">Back</a>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>


