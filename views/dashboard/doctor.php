<?php
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Doctor Dashboard</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="row">
        <div class="col-md-4"><div class="info-box"><span class="info-box-icon bg-primary"><i class="fas fa-calendar"></i></span><div class="info-box-content"><span class="info-box-text">Monthly Appointments</span><span class="info-box-number"><?= e((string) $monthlyTotal) ?></span></div></div></div>
        <div class="col-md-4"><div class="info-box"><span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span><div class="info-box-content"><span class="info-box-text">Pending</span><span class="info-box-number"><?= e((string) $pendingTotal) ?></span></div></div></div>
        <div class="col-md-4"><div class="info-box"><span class="info-box-icon bg-success"><i class="fas fa-check"></i></span><div class="info-box-content"><span class="info-box-text">Completed</span><span class="info-box-number"><?= e((string) $completedTotal) ?></span></div></div></div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Today's Appointments</h3></div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover mb-0">
            <thead><tr><th>Time</th><th>Patient</th><th>Status</th><th>Reason</th></tr></thead>
            <tbody>
              <?php foreach ($todayAppointments as $appt): ?>
                <tr>
                  <td><?= e(formatTime($appt['appt_time'])) ?></td>
                  <td><?= e(displayName($appt['patient_name'])) ?></td>
                  <td><span class="badge badge-info"><?= e($appt['status']) ?></span></td>
                  <td><?= e($appt['reason'] ?? '-') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Upcoming (Next 5)</h3></div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover mb-0">
            <thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($upcomingAppointments as $appt): ?>
                <tr>
                  <td><?= e(formatDate($appt['appt_date'])) ?></td>
                  <td><?= e(formatTime($appt['appt_time'])) ?></td>
                  <td><?= e(displayName($appt['patient_name'])) ?></td>
                  <td><span class="badge badge-secondary"><?= e($appt['status']) ?></span></td>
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


