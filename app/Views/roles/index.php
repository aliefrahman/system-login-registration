<?php

use App\Core\Security;

/** @var array<int, array<string, mixed>> $roles */
/** @var array{type: string, message: string}|null $flash */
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
    <h2 class="fw-bold mb-1">Manajemen Role</h2>
    <p class="text-muted mb-0">Kelola role pengguna sistem.</p>
  </div>
  <a href="/admin/roles/create" class="btn btn-primary d-inline-flex align-items-center gap-2 rounded-pill px-4">
    <i class="bi bi-plus-lg"></i>
    Tambah Role
  </a>
</div>

<div class="card dashboard-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="ps-4">ID</th>
          <th>Nama</th>
          <th>Slug</th>
          <th class="text-end pe-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($roles)): ?>
          <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada role.</td></tr>
        <?php else: ?>
          <?php foreach ($roles as $role): ?>
            <tr>
              <td class="ps-4 text-muted small"><?= (int) $role['id'] ?></td>
              <td class="fw-semibold"><?= Security::e((string) $role['name']) ?></td>
              <td><span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2"><?= Security::e((string) $role['slug']) ?></span></td>
              <td class="text-end pe-4">
                <a href="/admin/roles/<?= (int) $role['id'] ?>/edit" class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center gap-1">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <form method="POST" action="/admin/roles/<?= (int) $role['id'] ?>/delete" class="d-inline" onsubmit="return confirm('Hapus role ini?');">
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
