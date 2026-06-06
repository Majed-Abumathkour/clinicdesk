<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Add Prescription</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body">
          <p><strong>Patient:</strong> <?= e(displayName($appointment['patient_name'])) ?></p>
          <p><strong>Date:</strong> <?= e(formatDate($appointment['appt_date'])) ?> at <?= e(formatTime($appointment['appt_time'])) ?></p>

          <form method="post" action="<?= e(appUrl('prescriptions', 'store')) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
            <input type="hidden" name="appointment_id" value="<?= e((string)$appointment['id']) ?>">

            <div class="form-group"><label>Diagnosis</label><textarea class="form-control" rows="4" name="diagnosis" required></textarea></div>
            <div class="form-group"><label>Medications</label><textarea class="form-control" rows="4" name="medications" required></textarea></div>
            <div class="form-group"><label>Notes (Optional)</label><textarea class="form-control" rows="3" name="notes"></textarea></div>
            <div class="form-group"><label>Prescription PDF (Optional, max 3MB)</label><input class="form-control-file" type="file" name="prescription_file" accept="application/pdf"></div>

            <button class="btn btn-primary" type="submit">Save Prescription</button>
            <a class="btn btn-secondary" href="<?= e(appUrl('appointments', 'show', ['id' => (int)$appointment['id']])) ?>">Back</a>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>


