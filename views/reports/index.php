<?php
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$queryBase = [
  'start_date' => $filters['start_date'],
  'end_date' => $filters['end_date'],
  'doctor_id' => $filters['doctor_id'],
  'status' => $filters['status'],
];
$exportUrl = appUrl('reports', 'index', array_merge($queryBase, ['export' => 'csv']));
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Appointment Reports</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body">
          <form method="get" class="form-row">
            <input type="hidden" name="page" value="reports">
            <input type="hidden" name="action" value="index">

            <div class="form-group col-md-2"><label>Start Date</label><input type="date" class="form-control" name="start_date" value="<?= e($filters['start_date']) ?>" required></div>
            <div class="form-group col-md-2"><label>End Date</label><input type="date" class="form-control" name="end_date" value="<?= e($filters['end_date']) ?>" required></div>
            <div class="form-group col-md-3"><label>Doctor</label>
              <select class="form-control" name="doctor_id">
                <option value="0">All Doctors</option>
                <?php foreach ($doctors as $doctor): ?>
                  <option value="<?= e((string)$doctor['id']) ?>" <?= (int)$filters['doctor_id'] === (int)$doctor['id'] ? 'selected' : '' ?>><?= e(displayName($doctor['name'])) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-2"><label>Status</label>
              <select class="form-control" name="status">
                <option value="">All</option>
                <?php foreach (['pending','confirmed','completed','cancelled'] as $status): ?>
                  <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-3 d-flex align-items-end">
              <button class="btn btn-primary mr-2" type="submit">Generate</button>
              <?php if (!empty($rows)): ?><a class="btn btn-success" href="<?= e($exportUrl) ?>">Export CSV</a><?php endif; ?>
            </div>
          </form>

          <?php if (!empty($rows)): ?>
            <div class="table-responsive mt-3">
              <table class="table table-bordered table-hover datatable">
                <thead><tr><th>Patient</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th><th>Reason</th></tr></thead>
                <tbody>
                  <?php foreach ($rows as $row): ?>
                    <tr>
                      <td><?= e(displayName($row['patient_name'])) ?></td>
                      <td><?= e(displayName($row['doctor_name'])) ?></td>
                      <td><?= e($row['specialization_name']) ?></td>
                      <td><?= e(formatDate($row['appt_date'])) ?></td>
                      <td><?= e(formatTime($row['appt_time'])) ?></td>
                      <td><?= e($row['status']) ?></td>
                      <td><?= e($row['reason'] ?? '-') ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <div class="mt-3">
              <strong>Total:</strong> <?= e((string) count($rows)) ?>
              <?php foreach ($summary as $status => $count): ?>
                <span class="ml-3"><strong><?= e(ucfirst($status)) ?>:</strong> <?= e((string)$count) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>


