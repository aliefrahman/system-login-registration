<?php

use App\Core\Security;

/** @var string $activeForm */
/** @var array{type: string, message: string}|null $flash */
$isRegister = ($activeForm ?? 'login') === 'register';

$flashIcon = match ($flash['type'] ?? '') {
    'success' => 'bi-check-circle-fill',
    'warning' => 'bi-exclamation-triangle-fill',
    'danger' => 'bi-x-circle-fill',
    default => 'bi-info-circle-fill',
};
?>
<div class="container">
  <div class="row justify-content-center align-items-center min-vh-100 py-4 py-md-5">
    <div class="col-12 col-sm-10 col-md-8 col-lg-10 col-xl-9">
      <div class="auth-card row g-0 overflow-hidden shadow-lg">
        <!-- Left Brand Panel (Desktop) -->
        <div class="col-lg-5 auth-brand-panel d-none d-lg-flex flex-column justify-content-between p-5 text-white">
          <div>
            <div class="d-flex align-items-center gap-2 mb-5">
              <span class="brand-badge-light">
                <i class="bi bi-shield-lock-fill"></i>
              </span>
              <span class="fw-bold fs-5 tracking-tight">Multi-Role Auth</span>
            </div>
            <h2 class="fw-bold mb-3 lh-sm">Autentikasi aman, cepat, dan terstruktur.</h2>
            <p class="text-white-50 mb-0">Sistem login &amp; registrasi berbasis arsitektur MVC dengan perlindungan berlapis dan dukungan PostgreSQL.</p>
          </div>

          <div class="d-flex flex-column gap-3 mt-5 pt-3 border-top border-white border-opacity-10">
            <div class="d-flex align-items-center gap-3">
              <span class="feature-icon"><i class="bi bi-fingerprint"></i></span>
              <span class="small text-white-75">CSRF token &amp; password hashing</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span class="feature-icon"><i class="bi bi-person-badge"></i></span>
              <span class="small text-white-75">Kontrol akses multi-role (User &amp; Admin)</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span class="feature-icon"><i class="bi bi-database-lock"></i></span>
              <span class="small text-white-75">PDO Prepared Statements PostgreSQL</span>
            </div>
          </div>
        </div>

        <!-- Right Form Panel -->
        <div class="col-lg-7 bg-white p-4 p-sm-5">
          <!-- Mobile Brand Header -->
          <div class="d-flex d-lg-none align-items-center justify-content-center gap-2 mb-4">
            <span class="brand-badge">
              <i class="bi bi-shield-lock-fill"></i>
            </span>
            <span class="fw-bold fs-5 text-dark">Multi-Role Auth</span>
          </div>

          <!-- Heading -->
          <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1 toggle-text"><?= $isRegister ? 'Buat Akun Baru' : 'Selamat Datang Kembali' ?></h3>
            <p class="text-muted small mb-0 toggle-subtitle">
              <?= $isRegister ? 'Lengkapi formulir di bawah untuk mendaftar.' : 'Masuk ke akun Anda untuk melanjutkan ke dashboard.' ?>
            </p>
          </div>

          <!-- Segmented Switcher -->
          <div class="auth-switcher mb-4" role="tablist" aria-label="Authentication mode">
            <a href="/login"
               class="auth-switch-btn toggle-to-login <?= $isRegister ? '' : 'active' ?>"
               role="tab"
               aria-selected="<?= $isRegister ? 'false' : 'true' ?>">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
            <a href="/register"
               class="auth-switch-btn toggle-to-register <?= $isRegister ? 'active' : '' ?>"
               role="tab"
               aria-selected="<?= $isRegister ? 'true' : 'false' ?>">
              <i class="bi bi-person-plus me-1"></i>Register
            </a>
          </div>

          <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= Security::e($flash['type']) ?> alert-dismissible fade show d-flex align-items-start gap-2 rounded-3" role="alert">
              <i class="bi <?= $flashIcon ?> mt-1 flex-shrink-0"></i>
              <div class="small text-break flex-grow-1"><?= Security::e($flash['message']) ?></div>
              <button type="button" class="btn-close flex-shrink-0" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <!-- Login Form -->
          <form id="loginForm" method="POST" action="/login" class="needs-validation <?= $isRegister ? 'd-none' : '' ?>" novalidate>
            <?= Security::csrfField() ?>
            <div class="mb-3">
              <label for="loginEmail" class="form-label fw-medium small text-secondary">Alamat Email</label>
              <div class="input-group input-group-elevated">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="loginEmail" type="email" name="email" class="form-control" placeholder="nama@email.com" autocomplete="email" required>
              </div>
              <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
            </div>

            <div class="mb-4">
              <label for="loginPassword" class="form-label fw-medium small text-secondary">Password</label>
              <div class="input-group input-group-elevated">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="loginPassword" type="password" name="password" class="form-control" placeholder="Masukkan password Anda" autocomplete="current-password" required>
                <button type="button" class="input-group-text toggle-password" aria-label="Tampilkan atau sembunyikan password">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div class="invalid-feedback">Password wajib diisi.</div>
            </div>

            <button type="submit" class="btn btn-primary btn-auth w-100 d-flex align-items-center justify-content-center gap-2 mb-3">
              <span>Masuk Sekarang</span>
              <i class="bi bi-arrow-right"></i>
            </button>

            <p class="text-center text-muted small mb-0">
              Belum punya akun?
              <a href="/register" class="fw-semibold toggle-to-register text-decoration-none">Daftar di sini</a>
            </p>
          </form>

          <!-- Register Form -->
          <form id="registerForm" method="POST" action="/register" class="needs-validation <?= $isRegister ? '' : 'd-none' ?>" novalidate>
            <?= Security::csrfField() ?>
            <div class="mb-3">
              <label for="registerName" class="form-label fw-medium small text-secondary">Nama Lengkap</label>
              <div class="input-group input-group-elevated">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input id="registerName" type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" autocomplete="name" required>
              </div>
              <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
            </div>

            <div class="mb-3">
              <label for="registerEmail" class="form-label fw-medium small text-secondary">Alamat Email</label>
              <div class="input-group input-group-elevated">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="registerEmail" type="email" name="email" class="form-control" placeholder="nama@email.com" autocomplete="email" required>
              </div>
              <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
            </div>

            <div class="mb-3">
              <label for="registerPassword" class="form-label fw-medium small text-secondary">Password</label>
              <div class="input-group input-group-elevated">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="registerPassword" type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter" autocomplete="new-password" required>
                <button type="button" class="input-group-text toggle-password" aria-label="Tampilkan atau sembunyikan password">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div class="invalid-feedback">Password minimal 6 karakter.</div>
            </div>

            <div class="mb-3">
              <label for="registerPasswordConfirm" class="form-label fw-medium small text-secondary">Ulangi Password</label>
              <div class="input-group input-group-elevated">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input id="registerPasswordConfirm" type="password" name="password_confirmation" class="form-control" minlength="6" placeholder="Ketik ulang password" autocomplete="new-password" required>
                <button type="button" class="input-group-text toggle-password" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div class="invalid-feedback">Konfirmasi password harus sama dengan password.</div>
            </div>

            <div class="mb-4">
              <label for="registerRole" class="form-label fw-medium small text-secondary">Peran (Role)</label>
              <div class="input-group input-group-elevated">
                <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                <select id="registerRole" name="role" class="form-select" required>
                  <option value="user">User — Akses standar</option>
                  <option value="admin">Admin — Akses penuh</option>
                </select>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-auth w-100 d-flex align-items-center justify-content-center gap-2 mb-3">
              <span>Buat Akun</span>
              <i class="bi bi-person-check"></i>
            </button>

            <p class="text-center text-muted small mb-0">
              Sudah punya akun?
              <a href="/login" class="fw-semibold toggle-to-login text-decoration-none">Masuk di sini</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
