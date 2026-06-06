<?php
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$roleTotals = ['admin' => 0, 'doctor' => 0, 'patient' => 0];
foreach ($userCounts as $row) {
    $roleTotals[$row['role']] = (int) $row['total'];
}

$statusTotals = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
foreach ($weeklyStatus as $row) {
    $statusTotals[$row['status']] = (int) $row['total'];
}
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid"><h1>Admin Dashboard</h1></div>
  </section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="row">
        <div class="col-lg-3 col-6"><div class="small-box bg-info"><div class="inner"><h3><?= e((string) $roleTotals['admin']) ?></h3><p>Admins</p></div></div></div>
        <div class="col-lg-3 col-6"><div class="small-box bg-success"><div class="inner"><h3><?= e((string) $roleTotals['doctor']) ?></h3><p>Doctors</p></div></div></div>
        <div class="col-lg-3 col-6"><div class="small-box bg-warning"><div class="inner"><h3><?= e((string) $roleTotals['patient']) ?></h3><p>Patients</p></div></div></div>
        <div class="col-lg-3 col-6"><div class="small-box bg-primary"><div class="inner"><h3><?= e((string) $appointmentsToday) ?></h3><p>Appointments Today</p></div></div></div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header"><h3 class="card-title">This Week by Status</h3></div>
            <div class="card-body p-0">
              <table class="table table-sm mb-0">
                <tr><th>Pending</th><th>Confirmed</th><th>Completed</th><th>Cancelled</th></tr>
                <tr>
                  <td><?= e((string) $statusTotals['pending']) ?></td>
                  <td><?= e((string) $statusTotals['confirmed']) ?></td>
                  <td><?= e((string) $statusTotals['completed']) ?></td>
                  <td><?= e((string) $statusTotals['cancelled']) ?></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Recent Appointments</h3></div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover text-nowrap mb-0">
            <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($recentAppointments as $item): ?>
                <tr>
                  <td><?= e(displayName($item['patient_name'])) ?></td>
                  <td><?= e(displayName($item['doctor_name'])) ?></td>
                  <td><?= e(formatDate($item['appt_date'])) ?></td>
                  <td><?= e(formatTime($item['appt_time'])) ?></td>
                  <td><span class="badge badge-info"><?= e($item['status']) ?></span></td>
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


