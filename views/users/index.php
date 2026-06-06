<?php
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$baseUrl = appUrl('users', 'index', ['role' => $filters['role'], 'search' => $filters['search']]);
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Users</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="card">
        <div class="card-header">
          <a href="<?= e(appUrl('users', 'create')) ?>" class="btn btn-primary btn-sm">Create User</a>
        </div>
        <div class="card-body">
          <form method="get" class="form-row mb-3">
            <input type="hidden" name="page" value="users">
            <input type="hidden" name="action" value="index">
            <div class="col-md-3"><select class="form-control" name="role"><option value="">All Roles</option><option value="admin" <?= $filters['role']==='admin'?'selected':'' ?>>Admin</option><option value="doctor" <?= $filters['role']==='doctor'?'selected':'' ?>>Doctor</option><option value="patient" <?= $filters['role']==='patient'?'selected':'' ?>>Patient</option></select></div>
            <div class="col-md-4"><input class="form-control" type="text" name="search" value="<?= e($filters['search']) ?>" placeholder="Search by name/email"></div>
            <div class="col-md-2"><button class="btn btn-secondary btn-block" type="submit">Filter</button></div>
          </form>

          <div class="table-responsive">
            <table class="table table-bordered table-hover datatable">
              <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
              <?php foreach ($users as $item): ?>
                <tr>
                  <td><?= e(displayName($item['name'])) ?></td>
                  <td><?= e($item['email']) ?></td>
                  <td><?= e($item['role']) ?></td>
                  <td><?= e($item['phone'] ?? '-') ?></td>
                  <td><span class="badge badge-<?= (int)$item['is_active'] === 1 ? 'success' : 'danger' ?>"><?= (int)$item['is_active'] === 1 ? 'Active' : 'Inactive' ?></span></td>
                  <td>
                    <a class="btn btn-sm btn-info" href="<?= e(appUrl('users', 'edit', ['id' => (int)$item['id']])) ?>">Edit</a>
                  </td>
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


