<?php
use core\CSRF;
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Create User</h1></div></section>
  <section class="content">
    <div class="container-fluid">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <div class="card">
        <div class="card-body">
          <form method="post" action="<?= e(appUrl('users', 'store')) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
            <div class="form-row">
              <div class="form-group col-md-6"><label>Name</label><input class="form-control" name="name" required></div>
              <div class="form-group col-md-6"><label>Email</label><input class="form-control" type="email" name="email" required></div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4"><label>Temporary Password</label><input class="form-control" type="password" name="password" required></div>
              <div class="form-group col-md-4"><label>Role</label>
                <select class="form-control" name="role" id="roleSelect">
                  <option value="patient">Patient</option>
                  <option value="doctor">Doctor</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
              <div class="form-group col-md-4"><label>Phone</label><input class="form-control" name="phone"></div>
            </div>

            <div class="form-group">
              <label>Avatar / Doctor Photo (JPEG/PNG, max 1MB)</label>
              <input class="form-control-file" type="file" name="avatar" accept="image/jpeg,image/png">
            </div>

            <div class="form-group form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
              <label class="form-check-label" for="isActive">Active account</label>
            </div>

            <div id="doctorFields" class="border rounded p-3" style="display:none;">
              <h5>Doctor Details</h5>
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label>Specialization</label>
                  <select class="form-control" name="specialization_id">
                    <option value="">Choose...</option>
                    <?php foreach ($specializations as $spec): ?>
                      <option value="<?= e((string)$spec['id']) ?>"><?= e($spec['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group col-md-4"><label>Consultation Fee</label><input class="form-control" type="number" step="0.01" name="consultation_fee" value="0"></div>
                <div class="form-group col-md-4"><label>Available Days</label>
                  <div class="d-flex flex-wrap">
                    <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
                      <label class="mr-2"><input type="checkbox" name="available_days[]" value="<?= e($day) ?>" <?= in_array($day, ['Sun','Mon','Tue','Wed','Thu'], true) ? 'checked' : '' ?>> <?= e($day) ?></label>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
              <div class="form-group"><label>Bio</label><textarea class="form-control" name="bio" rows="3"></textarea></div>
            </div>

            <button class="btn btn-primary" type="submit">Create User</button>
            <a class="btn btn-secondary" href="<?= e(appUrl('users', 'index')) ?>">Back</a>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<script>
  (function () {
    const roleSelect = document.getElementById('roleSelect');
    const doctorFields = document.getElementById('doctorFields');
    function toggleDoctorFields() {
      doctorFields.style.display = roleSelect.value === 'doctor' ? 'block' : 'none';
    }
    roleSelect.addEventListener('change', toggleDoctorFields);
    toggleDoctorFields();
  })();
</script>
<?php require __DIR__ . '/../partials/footer.php'; ?>

