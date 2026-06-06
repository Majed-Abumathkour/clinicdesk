<?php
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$baseUrl = appUrl('doctors', 'index', ['search' => $search ?? '']);
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1><?= $isAdmin ? 'Doctors' : 'My Doctor Profile' ?></h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body">
          <?php if ($isAdmin): ?>
            <form method="get" class="form-row mb-3">
              <input type="hidden" name="page" value="doctors">
              <input type="hidden" name="action" value="index">
              <div class="col-md-4"><input class="form-control" type="text" name="search" value="<?= e($search) ?>" placeholder="Search by doctor/specialization"></div>
              <div class="col-md-2"><button class="btn btn-secondary btn-block" type="submit">Search</button></div>
            </form>
          <?php endif; ?>

          <div class="table-responsive">
            <table class="table table-bordered table-hover datatable">
              <thead><tr><th>Name</th><th>Specialization</th><th>Fee</th><th>Available Days</th><th>Action</th></tr></thead>
              <tbody>
              <?php foreach ($doctors as $doctor): ?>
                <tr>
                  <td><?= e(displayName($doctor['name'])) ?></td>
                  <td><?= e($doctor['specialization_name']) ?></td>
                  <td><?= e((string)$doctor['consultation_fee']) ?></td>
                  <td><?= e($doctor['available_days']) ?></td>
                  <td><a class="btn btn-sm btn-info" href="<?= e(appUrl('doctors', 'edit', ['id' => (int)$doctor['id']])) ?>">Edit</a></td>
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


