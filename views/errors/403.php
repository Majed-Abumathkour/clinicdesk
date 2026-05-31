<?php
http_response_code(403);
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>403 Forbidden</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/public/assets/adminlte/dist/css/adminlte.min.css">
</head>
<body class="hold-transition">
<section class="content mt-5">
  <div class="container-fluid">
    <div class="error-page">
      <h2 class="headline text-warning">403</h2>
      <div class="error-content">
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Access denied.</h3>
        <p>You are not authorized to view this page. <a href="<?= e(appUrl('dashboard', 'index')) ?>">Return to dashboard</a>.</p>
      </div>
    </div>
  </div>
</section>
</body>
</html>

