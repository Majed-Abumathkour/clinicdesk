<?php

use core\CSRF;
?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?= e(appUrl('dashboard', 'index')) ?>" class="nav-link">Dashboard</a>
    </li>
  </ul>

  <ul class="navbar-nav ml-auto align-items-center">
    <li class="nav-item mr-3 text-muted small">
      <?= e(displayName(core\Auth::currentUser()['name'] ?? 'Guest')) ?>
    </li>
    <li class="nav-item">
      <form method="post" action="<?= e(appUrl('auth', 'logout')) ?>" class="m-0">
        <input type="hidden" name="csrf_token" value="<?= e(CSRF::generateToken()) ?>">
        <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
      </form>
    </li>
  </ul>
</nav>


