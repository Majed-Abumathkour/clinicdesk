<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Specializations</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="card">
        <div class="card-body">
          <form method="post" action="<?= e(appUrl('doctors', 'addSpecialization')) ?>" class="form-inline mb-3">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
            <input class="form-control mr-2" name="name" placeholder="Specialization name" required>
            <button class="btn btn-primary" type="submit">Add</button>
          </form>

          <table class="table table-bordered datatable">
            <thead><tr><th>Name</th><th width="160">Action</th></tr></thead>
            <tbody>
              <?php foreach ($specializations as $spec): ?>
                <tr>
                  <td><?= e($spec['name']) ?></td>
                  <td>
                    <form method="post" action="<?= e(appUrl('doctors', 'deleteSpecialization')) ?>" onsubmit="return confirm('Delete specialization?');">
                      <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
                      <input type="hidden" name="id" value="<?= e((string)$spec['id']) ?>">
                      <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                    </form>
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

