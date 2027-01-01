<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Core\Session;
use App\Models\Role;

class RoleController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin');

        $roleModel = new Role();
        $roles = $roleModel->all();

        $this->view('roles/index', [
            'title' => 'Manajemen Role',
            'name' => (string) Session::get('name', 'Admin'),
            'roles' => $roles,
            'flash' => Session::pullFlash(),
        ], 'main');
    }

    public function create(): void
    {
        $this->requireRole('admin');

        $this->view('roles/form', [
            'title' => 'Tambah Role',
            'name' => (string) Session::get('name', 'Admin'),
            'role' => null,
            'flash' => Session::pullFlash(),
        ], 'main');
    }

    public function store(): void
    {
        $this->requireRole('admin');
        $this->verifyCsrfOrFail('/admin/roles/create');

        $name = Security::sanitizeString((string) ($_POST['name'] ?? ''));
        $slug = Security::sanitizeString((string) ($_POST['slug'] ?? ''));

        if ($name === '' || $slug === '') {
            Session::setFlash('danger', 'Nama dan slug wajib diisi.');
            $this->redirect('/admin/roles/create');
        }

        $roleModel = new Role();
        if ($roleModel->existsBySlug($slug)) {
            Session::setFlash('danger', 'Slug sudah digunakan!');
            $this->redirect('/admin/roles/create');
        }

        $roleModel->create($name, $slug);
        Security::regenerateCsrfToken();
        Session::setFlash('success', 'Role berhasil ditambahkan.');
        $this->redirect('/admin/roles');
    }

    public function edit(int $id): void
    {
        $this->requireRole('admin');

        $roleModel = new Role();
        $role = $roleModel->findById($id);
        if ($role === null) {
            Session::setFlash('danger', 'Role tidak ditemukan.');
            $this->redirect('/admin/roles');
        }

        $this->view('roles/form', [
            'title' => 'Edit Role',
            'name' => (string) Session::get('name', 'Admin'),
            'role' => $role,
            'flash' => Session::pullFlash(),
        ], 'main');
    }

    public function update(int $id): void
    {
        $this->requireRole('admin');
        $this->verifyCsrfOrFail('/admin/roles/' . $id . '/edit');

        $name = Security::sanitizeString((string) ($_POST['name'] ?? ''));
        $slug = Security::sanitizeString((string) ($_POST['slug'] ?? ''));

        if ($name === '' || $slug === '') {
            Session::setFlash('danger', 'Nama dan slug wajib diisi.');
            $this->redirect('/admin/roles/' . $id . '/edit');
        }

        $roleModel = new Role();
        if ($roleModel->existsBySlug($slug, $id)) {
            Session::setFlash('danger', 'Slug sudah digunakan role lain!');
            $this->redirect('/admin/roles/' . $id . '/edit');
        }

        $roleModel->update($id, $name, $slug);
        Security::regenerateCsrfToken();
        Session::setFlash('success', 'Role berhasil diperbarui.');
        $this->redirect('/admin/roles');
    }

    public function destroy(int $id): void
    {
        $this->requireRole('admin');
        $this->verifyCsrfOrFail('/admin/roles');

        $roleModel = new Role();
        try {
            $roleModel->delete($id);
            Security::regenerateCsrfToken();
            Session::setFlash('success', 'Role berhasil dihapus.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', 'Role tidak dapat dihapus (masih digunakan).');
        }
        $this->redirect('/admin/roles');
    }
}
