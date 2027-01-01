<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Env;
use App\Core\Security;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Session::isAuthenticated()) {
            $this->redirect($this->dashboardPathForRole(Session::userRole()));
        }

        $this->view('auth/index', [
            'title' => 'Login',
            'activeForm' => 'login',
            'flash' => Session::pullFlash(),
        ], 'auth');
    }

    public function showRegister(): void
    {
        if (Session::isAuthenticated()) {
            $this->redirect($this->dashboardPathForRole(Session::userRole()));
        }

        $this->view('auth/index', [
            'title' => 'Register',
            'activeForm' => 'register',
            'flash' => Session::pullFlash(),
        ], 'auth');
    }

    public function login(): void
    {
        $this->verifyCsrfOrFail('/login');

        $email = Security::sanitizeEmail((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            Session::setFlash('danger', 'Email dan password wajib diisi dengan benar.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user === null) {
            Session::setFlash('danger', 'Email tidak terdaftar!');
            $this->redirect('/login');
        }

        if (!password_verify($password, (string) $user['password'])) {
            Session::setFlash('danger', 'Password salah!');
            $this->redirect('/login');
        }

        if (!(bool) $user['is_verified']) {
            Session::setFlash('warning', 'Akun belum diverifikasi! Silakan cek link verifikasi Anda.');
            $this->redirect('/login');
        }

        Session::loginUser($user);
        Security::regenerateCsrfToken();

        $this->redirect($this->dashboardPathForRole((string) ($user['role_slug'] ?? $user['role'] ?? 'user')));
    }

    public function register(): void
    {
        $this->verifyCsrfOrFail('/register');

        $name = Security::sanitizeString((string) ($_POST['name'] ?? ''));
        $email = Security::sanitizeEmail((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
        $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';

        if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            Session::setFlash('danger', 'Nama, email valid, dan password minimal 6 karakter wajib diisi.');
            $this->redirect('/register');
        }

        if ($password !== $passwordConfirmation) {
            Session::setFlash('danger', 'Konfirmasi password tidak cocok dengan password.');
            $this->redirect('/register');
        }

        $userModel = new User();

        if ($userModel->existsByEmail($email)) {
            Session::setFlash('danger', 'Email sudah terdaftar!');
            $this->redirect('/register');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $verificationCode = bin2hex(random_bytes(32));

        $userModel->create($name, $email, $hashedPassword, $role, $verificationCode);
        Security::regenerateCsrfToken();

        $message = 'Registrasi berhasil! Cek email untuk verifikasi.';
        if (Env::get('APP_ENV', 'production') === 'local') {
            $appUrl = rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/');
            $verifyUrl = $appUrl . '/verify?code=' . urlencode($verificationCode);
            $message .= ' Link verifikasi (local): ' . $verifyUrl;
        }

        Session::setFlash('success', $message);
        $this->redirect('/login');
    }

    public function verify(): void
    {
        $code = trim((string) ($_GET['code'] ?? ''));
        if ($code === '') {
            Session::setFlash('danger', 'Kode verifikasi tidak ditemukan.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByVerificationCode($code);

        if ($user === null) {
            Session::setFlash('danger', 'Kode verifikasi tidak valid atau sudah digunakan.');
            $this->redirect('/login');
        }

        $userModel->markVerified((int) $user['id']);
        Session::setFlash('success', 'Email berhasil diverifikasi! Silakan login.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        $this->verifyCsrfOrFail('/');

        Session::destroy();
        $this->redirect('/login');
    }

    private function dashboardPathForRole(?string $role): string
    {
        return $role === 'admin' ? '/admin/dashboard' : '/user/dashboard';
    }
}
