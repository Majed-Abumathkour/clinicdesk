<?php
http_response_code(404);
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>404 Not Found</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/public/assets/adminlte/dist/css/adminlte.min.css">
</head>
<body class="hold-transition">
<section class="content mt-5">
  <div class="container-fluid">
    <div class="error-page">
      <h2 class="headline text-warning">404</h2>
      <div class="error-content">
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Page not found.</h3>
        <p>The page you requested could not be found. <a href="<?= e(appUrl('dashboard', 'index')) ?>">Return to dashboard</a>.</p>
      </div>
    </div>
  </div>
</section>
</body>
</html>

