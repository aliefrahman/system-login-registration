<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Core\Session;
use App\Models\Role;
use App\Models\User;

class UserController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin');

        $userModel = new User();
        $users = $userModel->all();

        $this->view('users/index', [
            'title' => 'Manajemen User',
            'name' => (string) Session::get('name', 'Admin'),
            'users' => $users,
            'flash' => Session::pullFlash(),
        ], 'main');
    }

    public function create(): void
    {
        $this->requireRole('admin');

        $this->view('users/form', [
            'title' => 'Tambah User',
            'name' => (string) Session::get('name', 'Admin'),
            'user' => null,
            'flash' => Session::pullFlash(),
        ], 'main');
    }

    public function store(): void
    {
        $this->requireRole('admin');
        $this->verifyCsrfOrFail('/admin/users/create');

        $name = Security::sanitizeString((string) ($_POST['name'] ?? ''));
        $email = Security::sanitizeEmail((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $role = in_array($_POST['role'] ?? 'user', ['user', 'admin'], true) ? (string) $_POST['role'] : 'user';

        if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            Session::setFlash('danger', 'Nama, email valid, dan password minimal 6 karakter wajib diisi.');
            $this->redirect('/admin/users/create');
        }

        $userModel = new User();
        if ($userModel->existsByEmail($email)) {
            Session::setFlash('danger', 'Email sudah terdaftar!');
            $this->redirect('/admin/users/create');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $userModel->create($name, $email, $hashedPassword, $role, '');
        // mark verified since admin-created
        // find by email to mark verified
        $created = $userModel->findByEmail($email);
        if ($created) {
            $userModel->markVerified((int) $created['id']);
        }

        Security::regenerateCsrfToken();
        Session::setFlash('success', 'User berhasil ditambahkan.');
        $this->redirect('/admin/users');
    }

    public function edit(int $id): void
    {
        $this->requireRole('admin');

        $userModel = new User();
        $user = $userModel->findById($id);
        if ($user === null) {
            Session::setFlash('danger', 'User tidak ditemukan.');
            $this->redirect('/admin/users');
        }

        $this->view('users/form', [
            'title' => 'Edit User',
            'name' => (string) Session::get('name', 'Admin'),
            'user' => $user,
            'flash' => Session::pullFlash(),
        ], 'main');
    }

    public function update(int $id): void
    {
        $this->requireRole('admin');
        $this->verifyCsrfOrFail('/admin/users/' . $id . '/edit');

        $name = Security::sanitizeString((string) ($_POST['name'] ?? ''));
        $email = Security::sanitizeEmail((string) ($_POST['email'] ?? ''));
        $role = in_array($_POST['role'] ?? 'user', ['user', 'admin'], true) ? (string) $_POST['role'] : 'user';
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::setFlash('danger', 'Nama dan email valid wajib diisi.');
            $this->redirect('/admin/users/' . $id . '/edit');
        }

        $userModel = new User();
        if ($userModel->existsByEmailExcept($email, $id)) {
            Session::setFlash('danger', 'Email sudah digunakan user lain!');
            $this->redirect('/admin/users/' . $id . '/edit');
        }

        $userModel->update($id, $name, $email, $role);
        if ($password !== '' && strlen($password) >= 6) {
            $userModel->updatePassword($id, password_hash($password, PASSWORD_DEFAULT));
        }

        Security::regenerateCsrfToken();
        Session::setFlash('success', 'User berhasil diperbarui.');
        $this->redirect('/admin/users');
    }

    public function destroy(int $id): void
    {
        $this->requireRole('admin');
        $this->verifyCsrfOrFail('/admin/users');

        if ($id === (int) Session::get('user_id')) {
            Session::setFlash('danger', 'Tidak dapat menghapus akun sendiri.');
            $this->redirect('/admin/users');
        }

        $userModel = new User();
        $userModel->delete($id);

        Security::regenerateCsrfToken();
        Session::setFlash('success', 'User berhasil dihapus.');
        $this->redirect('/admin/users');
    }
}
