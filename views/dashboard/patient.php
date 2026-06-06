<?php
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Patient Dashboard</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="row">
        <div class="col-md-4"><div class="small-box bg-warning"><div class="inner"><h3><?= e((string) $activeCount) ?></h3><p>Active Appointments</p></div></div></div>
        <div class="col-md-4"><div class="small-box bg-success"><div class="inner"><h3><?= e((string) $completedCount) ?></h3><p>Completed Appointments</p></div></div></div>
        <div class="col-md-4"><div class="small-box bg-info"><div class="inner"><h3><?= e((string) $prescriptionCount) ?></h3><p>Prescriptions</p></div></div></div>
      </div>

      <?php if ($nextAppointment): ?>
        <div class="card card-primary">
          <div class="card-header"><h3 class="card-title">Next Upcoming Appointment</h3></div>
          <div class="card-body">
            <p><strong>Doctor:</strong> <?= e(displayName($nextAppointment['doctor_name'])) ?></p>
            <p><strong>Date:</strong> <?= e(formatDate($nextAppointment['appt_date'])) ?></p>
            <p><strong>Time:</strong> <?= e(formatTime($nextAppointment['appt_time'])) ?></p>
          </div>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Active Appointments</h3></div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover mb-0">
            <thead><tr><th>Date</th><th>Time</th><th>Doctor</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($activeAppointments as $appt): ?>
                <tr>
                  <td><?= e(formatDate($appt['appt_date'])) ?></td>
                  <td><?= e(formatTime($appt['appt_time'])) ?></td>
                  <td><?= e(displayName($appt['doctor_name'])) ?></td>
                  <td><span class="badge badge-warning"><?= e($appt['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>


