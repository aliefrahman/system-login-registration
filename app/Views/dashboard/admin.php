<?php

use App\Core\Security;

/** @var string $name */
/** @var string $email */
/** @var int $totalUsers */
/** @var array{type: string, message: string}|null $flash */
?>
<?php if (!empty($flash)): ?>
  <div class="alert alert-<?= Security::e($flash['type']) ?> alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
    <i class="bi bi-info-circle-fill flex-shrink-0"></i>
    <div class="small flex-grow-1"><?= Security::e($flash['message']) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<!-- Welcome Banner -->
<div class="dashboard-hero p-4 p-md-5 mb-4 text-white">
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
    <div>
      <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-3 fw-medium">
        <i class="bi bi-shield-check me-1"></i>Panel Administrator
      </span>
      <h2 class="fw-bold mb-1">Selamat datang, <?= Security::e($name) ?>!</h2>
      <p class="text-white-75 mb-0">Anda memiliki akses penuh untuk memantau sistem autentikasi multi-role.</p>
    </div>
    <div class="hero-icon-circle d-none d-md-flex">
      <i class="bi bi-speedometer2"></i>
    </div>
  </div>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="card stat-card h-100">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="stat-icon bg-primary-subtle text-primary">
          <i class="bi bi-people-fill"></i>
        </div>
        <div>
          <p class="text-muted small mb-0">Total Pengguna</p>
          <h3 class="fw-bold mb-0"><?= (int) $totalUsers ?></h3>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card stat-card h-100">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="stat-icon bg-success-subtle text-success">
          <i class="bi bi-database-check"></i>
        </div>
        <div>
          <p class="text-muted small mb-0">Database</p>
          <h5 class="fw-bold mb-0">PostgreSQL</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card stat-card h-100">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="stat-icon bg-info-subtle text-info">
          <i class="bi bi-shield-lock-fill"></i>
        </div>
        <div>
          <p class="text-muted small mb-0">Keamanan Sesi</p>
          <h5 class="fw-bold mb-0">CSRF &amp; Strict</h5>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Account Info Card -->
<div class="card dashboard-card">
  <div class="card-header bg-white border-bottom px-4 py-3">
    <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
      <i class="bi bi-person-lines-fill text-primary"></i>
      Informasi Akun
    </h6>
  </div>
  <div class="card-body p-4">
    <div class="row g-3">
      <div class="col-sm-4">
        <div class="text-muted small mb-1"><i class="bi bi-person me-1"></i>Nama</div>
        <div class="fw-semibold text-dark"><?= Security::e($name) ?></div>
      </div>
      <div class="col-sm-4">
        <div class="text-muted small mb-1"><i class="bi bi-envelope me-1"></i>Email</div>
        <div class="fw-semibold text-dark"><?= Security::e($email) ?></div>
      </div>
      <div class="col-sm-4">
        <div class="text-muted small mb-1"><i class="bi bi-award me-1"></i>Role</div>
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
          <i class="bi bi-shield-fill-check me-1"></i>Administrator
        </span>
      </div>
    </div>
  </div>
</div>
