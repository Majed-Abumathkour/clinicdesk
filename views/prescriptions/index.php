<?php
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>My Prescriptions</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover datatable">
            <thead><tr><th>Doctor</th><th>Date</th><th>Diagnosis</th><th>Download</th></tr></thead>
            <tbody>
              <?php foreach ($prescriptions as $p): ?>
                <tr>
                  <td><?= e(displayName($p['doctor_name'])) ?></td>
                  <td><?= e(formatDate($p['appt_date'])) ?></td>
                  <td><?= e(mb_substr((string)$p['diagnosis'], 0, 70)) ?></td>
                  <td>
                    <?php if (!empty($p['file_path'])): ?>
                      <a class="btn btn-sm btn-success" href="<?= e(appUrl('prescriptions', 'download', ['id' => (int)$p['appointment_id']])) ?>">Download PDF</a>
                    <?php else: ?>
                      <span class="text-muted">No file</span>
                    <?php endif; ?>
                  </td>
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


