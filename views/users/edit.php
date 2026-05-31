<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$doctorDays = isset($doctor['available_days']) ? array_map('trim', explode(',', (string)$doctor['available_days'])) : [];
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Edit User</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="card">
        <div class="card-body">
          <form method="post" action="<?= e(appUrl('users', 'update')) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
            <input type="hidden" name="id" value="<?= e((string)$user['id']) ?>">
            <div class="form-row">
              <div class="form-group col-md-4"><label>Name</label><input class="form-control" name="name" value="<?= e($user['name']) ?>" required></div>
              <div class="form-group col-md-4"><label>Email</label><input class="form-control" value="<?= e($user['email']) ?>" disabled></div>
              <div class="form-group col-md-4"><label>Role</label><input class="form-control" value="<?= e($user['role']) ?>" disabled></div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6"><label>Phone</label><input class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
              <div class="form-group col-md-6"><label>Update Photo</label><input class="form-control-file" type="file" name="avatar" accept="image/jpeg,image/png"></div>
            </div>

            <?php if (!empty($user['avatar'])): ?>
              <p><small>Current photo:</small><br><img src="<?= e(BASE_URL . '/' . $user['avatar']) ?>" alt="avatar" style="max-width:120px"></p>
            <?php endif; ?>

            <div class="form-group form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="isActiveEdit" <?= (int)$user['is_active'] === 1 ? 'checked' : '' ?>>
              <label class="form-check-label" for="isActiveEdit">Active account</label>
            </div>

            <?php if (($user['role'] ?? '') === 'doctor'): ?>
              <div class="border rounded p-3 mb-3">
                <h5>Doctor Details</h5>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label>Specialization</label>
                    <select class="form-control" name="specialization_id">
                      <option value="">Choose...</option>
                      <?php foreach ($specializations as $spec): ?>
                        <option value="<?= e((string)$spec['id']) ?>" <?= isset($doctor['specialization_id']) && (int)$doctor['specialization_id'] === (int)$spec['id'] ? 'selected' : '' ?>><?= e($spec['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-group col-md-4"><label>Consultation Fee</label><input class="form-control" type="number" step="0.01" name="consultation_fee" value="<?= e((string)($doctor['consultation_fee'] ?? 0)) ?>"></div>
                  <div class="form-group col-md-4"><label>Available Days</label>
                    <div class="d-flex flex-wrap">
                      <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
                        <label class="mr-2"><input type="checkbox" name="available_days[]" value="<?= e($day) ?>" <?= in_array($day, $doctorDays, true) ? 'checked' : '' ?>> <?= e($day) ?></label>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
                <div class="form-group"><label>Bio</label><textarea class="form-control" name="bio" rows="3"><?= e($doctor['bio'] ?? '') ?></textarea></div>
              </div>
            <?php endif; ?>

            <button class="btn btn-primary" type="submit">Save Changes</button>
            <a class="btn btn-secondary" href="<?= e(appUrl('users', 'index')) ?>">Back</a>
          </form>
        </div>
      </div>

      <div class="card card-outline card-warning">
        <div class="card-header"><h3 class="card-title">Change Password</h3></div>
        <div class="card-body">
          <form method="post" action="<?= e(appUrl('users', 'changePassword')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
            <input type="hidden" name="id" value="<?= e((string)$user['id']) ?>">
            <div class="form-row">
              <div class="form-group col-md-5"><input class="form-control" type="password" name="new_password" placeholder="New password" required></div>
              <div class="form-group col-md-5"><input class="form-control" type="password" name="confirm_password" placeholder="Confirm password" required></div>
              <div class="form-group col-md-2"><button class="btn btn-warning btn-block" type="submit">Update</button></div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>

