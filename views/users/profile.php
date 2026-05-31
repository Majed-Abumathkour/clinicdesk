<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>My Profile</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="card">
        <div class="card-body">
          <form method="post" action="<?= e(appUrl('users', 'updateProfile')) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">

            <div class="form-row">
              <div class="form-group col-md-4"><label>Name</label><input class="form-control" name="name" value="<?= e($user['name']) ?>" required></div>
              <div class="form-group col-md-4"><label>Email</label><input class="form-control" value="<?= e($user['email']) ?>" disabled></div>
              <div class="form-group col-md-4"><label>Role</label><input class="form-control" value="<?= e($user['role']) ?>" disabled></div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6"><label>Phone</label><input class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
              <div class="form-group col-md-6"><label>Avatar / Photo</label><input class="form-control-file" type="file" name="avatar" accept="image/jpeg,image/png"></div>
            </div>

            <?php if (!empty($user['avatar'])): ?>
              <p><small>Current photo:</small><br><img src="<?= e(BASE_URL . '/' . $user['avatar']) ?>" alt="photo" style="max-width:140px"></p>
            <?php endif; ?>

            <button class="btn btn-primary" type="submit">Save Profile</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
