<?php

use App\Core\Security;

/** @var array{type: string, message: string}|null $flash */
/** @var array<int, array<string, mixed>> $users */
?>
<?php if (!empty($flash)): ?>
  <div class="alert alert-<?= Security::e($flash['type']) ?> alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
    <i class="bi bi-info-circle-fill flex-shrink-0"></i>
    <div class="small flex-grow-1"><?= Security::e($flash['message']) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
  <div>
    <h2 class="fw-bold mb-1">Manajemen User</h2>
    <p class="text-muted mb-0">Kelola seluruh pengguna sistem, termasuk akun admin.</p>
  </div>
  <a href="/admin/users/create" class="btn btn-primary d-inline-flex align-items-center gap-2 rounded-pill px-4">
    <i class="bi bi-plus-lg"></i>
    Tambah User
  </a>
</div>

<div class="card dashboard-card">
  <div class="card-header bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
    <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
      <i class="bi bi-people-fill text-primary"></i>
      Daftar Pengguna (<?= count($users) ?>)
    </h6>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th scope="col" class="ps-4">ID</th>
          <th scope="col">Nama</th>
          <th scope="col">Email</th>
          <th scope="col">Role</th>
          <th scope="col" class="text-center">Terverifikasi</th>
          <th scope="col" class="text-end pe-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">Belum ada pengguna.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($users as $user): ?>
            <tr>
              <td class="ps-4 text-muted small"><?= (int) $user['id'] ?></td>
              <td class="fw-semibold"><?= Security::e((string) $user['name']) ?></td>
              <td class="text-muted small"><?= Security::e((string) $user['email']) ?></td>
              <td>
                <span class="badge <?= $user['role_slug'] === 'admin' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' ?> rounded-pill px-3 py-2">
                  <i class="bi <?= $user['role_slug'] === 'admin' ? 'bi-shield-fill-check' : 'bi-person-badge' ?> me-1"></i>
                  <?= Security::e((string) $user['role_slug']) ?>
                </span>
              </td>
              <td class="text-center">
                <?php if ((bool) $user['is_verified']): ?>
                  <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2"><i class="bi bi-check2-circle"></i></span>
                <?php else: ?>
                  <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2"><i class="bi bi-clock"></i></span>
                <?php endif; ?>
              </td>
              <td class="text-end pe-4">
                <a href="/admin/users/<?= (int) $user['id'] ?>/edit" class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center gap-1">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <form method="POST" action="/admin/users/<?= (int) $user['id'] ?>/delete" class="d-inline" onsubmit="return confirm('Hapus user ini?');">
                  <?= Security::csrfField() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill d-inline-flex align-items-center gap-1">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
