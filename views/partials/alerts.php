<?php

$flashMessages = getFlash();
$typeMap = [
  'success' => 'success',
  'danger' => 'danger',
  'warning' => 'warning',
  'info' => 'info',
];
?>
<?php foreach ($flashMessages as $flash): ?>
  <?php $type = $typeMap[$flash['type'] ?? 'info'] ?? 'info'; ?>
  <div class="alert alert-<?= e($type) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message'] ?? '') ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
<?php endforeach; ?>

