<?php

use App\Core\Security;

/** @var array{type: string, message: string}|null $flash */
/** @var array<string, mixed>|null $role */
$isEdit = is_array($role);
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
    <h2 class="fw-bold mb-1"><?= $isEdit ? 'Edit Role' : 'Tambah Role' ?></h2>
    <p class="text-muted mb-0"><?= $isEdit ? 'Perbarui data role.' : 'Buat role baru.' ?></p>
  </div>
  <a href="/admin/roles" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-pill px-4">
    <i class="bi bi-arrow-left"></i>
    Kembali
  </a>
</div>

<div class="card dashboard-card">
  <div class="card-body p-4 p-md-5">
    <form method="POST" action="<?= $isEdit ? '/admin/roles/' . (int) $role['id'] . '/edit' : '/admin/roles/create' ?>">
      <?= Security::csrfField() ?>

      <div class="mb-3">
        <label for="name" class="form-label fw-semibold">Nama</label>
        <input type="text" id="name" name="name" class="form-control form-control-lg" required
               value="<?= Security::e($isEdit ? (string) $role['name'] : '') ?>">
      </div>

      <div class="mb-4">
        <label for="slug" class="form-label fw-semibold">Slug</label>
        <input type="text" id="slug" name="slug" class="form-control form-control-lg" required
               value="<?= Security::e($isEdit ? (string) $role['slug'] : '') ?>">
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-lg d-inline-flex align-items-center gap-2 rounded-pill px-4">
          <i class="bi bi-check-lg"></i>
          <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
        </button>
        <a href="/admin/roles" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Batal</a>
      </div>
    </form>
  </div>
</div>
