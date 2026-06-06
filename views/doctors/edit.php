<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

$days = isset($doctor['available_days']) ? array_map('trim', explode(',', (string)$doctor['available_days'])) : [];
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Edit Doctor</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body">
          <form method="post" action="<?= e(appUrl('doctors', 'update')) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
            <input type="hidden" name="id" value="<?= e((string)$doctor['id']) ?>">

            <div class="form-row">
              <div class="form-group col-md-6"><label>Doctor Name</label><input class="form-control" value="<?= e(displayName($doctor['name'])) ?>" disabled></div>
              <div class="form-group col-md-6"><label>Phone</label><input class="form-control" value="<?= e($doctor['phone'] ?? '') ?>" disabled></div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-4">
                <label>Specialization</label>
                <select class="form-control" name="specialization_id" <?= $isAdmin ? '' : 'disabled' ?>>
                  <?php foreach ($specializations as $spec): ?>
                    <option value="<?= e((string)$spec['id']) ?>" <?= (int)$doctor['specialization_id'] === (int)$spec['id'] ? 'selected' : '' ?>><?= e($spec['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group col-md-4"><label>Consultation Fee</label><input class="form-control" type="number" step="0.01" name="consultation_fee" value="<?= e((string)$doctor['consultation_fee']) ?>"></div>
              <div class="form-group col-md-4"><label>Profile Photo</label><input class="form-control-file" type="file" name="photo" accept="image/jpeg,image/png"></div>
            </div>

            <div class="form-group"><label>Available Days</label><div>
              <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
                <label class="mr-3"><input type="checkbox" name="available_days[]" value="<?= e($day) ?>" <?= in_array($day, $days, true) ? 'checked' : '' ?>> <?= e($day) ?></label>
              <?php endforeach; ?>
            </div></div>

            <div class="form-group"><label>Bio</label><textarea class="form-control" rows="4" name="bio"><?= e($doctor['bio'] ?? '') ?></textarea></div>

            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-secondary" href="<?= e(appUrl('doctors', 'index')) ?>">Back</a>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>


