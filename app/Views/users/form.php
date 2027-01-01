<?php

use App\Core\Security;

/** @var array{type: string, message: string}|null $flash */
/** @var array<string, mixed>|null $user */
$isEdit = is_array($user);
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
    <h2 class="fw-bold mb-1"><?= $isEdit ? 'Edit User' : 'Tambah User' ?></h2>
    <p class="text-muted mb-0"><?= $isEdit ? 'Perbarui data pengguna.' : 'Buat pengguna baru.' ?></p>
  </div>
  <a href="/admin/users" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-pill px-4">
    <i class="bi bi-arrow-left"></i>
    Kembali
  </a>
</div>

<div class="card dashboard-card">
  <div class="card-body p-4 p-md-5">
    <form method="POST" action="<?= $isEdit ? '/admin/users/' . (int) $user['id'] . '/edit' : '/admin/users/create' ?>">
      <?= Security::csrfField() ?>

      <div class="mb-3">
        <label for="name" class="form-label fw-semibold">Nama</label>
        <input type="text" id="name" name="name" class="form-control form-control-lg" required
               value="<?= Security::e($isEdit ? (string) $user['name'] : '') ?>">
      </div>

      <div class="mb-3">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" id="email" name="email" class="form-control form-control-lg" required
               value="<?= Security::e($isEdit ? (string) $user['email'] : '') ?>">
      </div>

      <div class="mb-3">
        <label for="role" class="form-label fw-semibold">Role</label>
        <select id="role" name="role" class="form-select form-select-lg">
          <option value="user" <?= ($isEdit && $user['role_slug'] === 'user') ? 'selected' : '' ?>>User</option>
          <option value="admin" <?= ($isEdit && $user['role_slug'] === 'admin') ? 'selected' : '' ?>>Admin</option>
        </select>
      </div>

      <div class="mb-4">
        <label for="password" class="form-label fw-semibold">
          Password <?= $isEdit ? '<span class="text-muted fw-normal small">(kosongkan jika tidak diubah)</span>' : '' ?>
        </label>
        <input type="password" id="password" name="password" class="form-control form-control-lg" <?= $isEdit ? '' : 'required' ?> minlength="6">
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-lg d-inline-flex align-items-center gap-2 rounded-pill px-4">
          <i class="bi bi-check-lg"></i>
          <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
        </button>
        <a href="/admin/users" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Batal</a>
      </div>
    </form>
  </div>
</div>
