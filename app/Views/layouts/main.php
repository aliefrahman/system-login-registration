<?php

use App\Core\Security;
use App\Core\Session;

/** @var string $title */
/** @var string $content */
$role = Session::userRole() ?? 'user';
$userName = (string) Session::get('name', 'User');
$initial = strtoupper(substr($userName, 0, 1) ?: 'U');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Security::e($title ?? 'Dashboard') ?> &middot; Multi-Role Auth</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" integrity="sha384-nWN3KqaaVcbEsCjLSV+2jMjh62Iny/+mN3srM8TZeM8N6aj7eDl5wwYggjAJ4/sJ" crossorigin="anonymous">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="dashboard-body min-vh-100 d-flex flex-column">
  <nav class="navbar navbar-expand-lg navbar-glass sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="<?= $role === 'admin' ? '/admin/dashboard' : '/user/dashboard' ?>">
        <span class="brand-badge">
          <i class="bi bi-shield-lock-fill"></i>
        </span>
        <span>Secure-Auth</span>
      </a>

      <div class="d-flex align-items-center gap-2 gap-md-3">
        <div class="d-flex align-items-center gap-2 gap-md-3">
          <?php if ($role === 'admin'): ?>
            <a href="/admin/users" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1 rounded-pill px-3">
              <i class="bi bi-people-fill"></i>
              <span class="d-none d-sm-inline">Users</span>
            </a>
            <a href="/admin/roles" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1 rounded-pill px-3">
              <i class="bi bi-shield-check"></i>
              <span class="d-none d-sm-inline">Roles</span>
            </a>
          <?php endif; ?>
          <div class="user-chip d-flex align-items-center gap-2">
            <div class="user-chip d-flex align-items-center gap-2">
              <span class="user-avatar"><?= Security::e($initial) ?></span>
              <div class="d-none d-sm-flex flex-column lh-sm">
                <span class="fw-semibold text-dark small"><?= Security::e($userName) ?></span>
                <span class="text-muted role-micro text-uppercase"><?= Security::e($role) ?></span>
              </div>
            </div>
            <form method="POST" action="/logout" class="m-0">
              <?= Security::csrfField() ?>
              <button type="submit" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1 rounded-pill px-3">
                <i class="bi bi-box-arrow-right"></i>
                <span class="d-none d-sm-inline">Logout</span>
              </button>
            </form>
          </div>
        </div>
  </nav>

  <main class="container py-4 py-md-5 flex-grow-1">
    <?= $content ?>
  </main>

  <footer class="py-3 text-center text-muted small border-top bg-white">
    <div class="container">
      <i class="bi bi-shield-check text-primary me-1"></i>
      Secure MVC Authentication &middot; PostgreSQL.
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>