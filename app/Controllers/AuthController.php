<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Env;
use App\Core\RateLimiter;
use App\Core\Security;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    private const RATE_LIMIT_WINDOW_SECONDS = 900; // 15 minutes
    private const LOGIN_MAX_PER_EMAIL_IP = 5;
    private const LOGIN_MAX_PER_IP = 20;
    private const REGISTER_MAX_PER_IP = 5;
    private const VERIFY_MAX_PER_IP = 10;

    // Pre-computed bcrypt hash used solely to equalize timing when email does not exist.
    private const DUMMY_PASSWORD_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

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

        $limiter = new RateLimiter();
        $ip = RateLimiter::clientIp();
        $emailIpKey = 'login:' . strtolower($email) . ':' . $ip;
        $ipKey = 'login_ip:' . $ip;

        if (
            $limiter->tooManyAttempts($emailIpKey, self::LOGIN_MAX_PER_EMAIL_IP) ||
            $limiter->tooManyAttempts($ipKey, self::LOGIN_MAX_PER_IP)
        ) {
            Session::setFlash('danger', 'Terlalu banyak percobaan login. Silakan coba lagi dalam beberapa menit.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        $storedHash = $user !== null ? (string) $user['password'] : self::DUMMY_PASSWORD_HASH;
        $passwordValid = password_verify($password, $storedHash);

        if ($user === null || !$passwordValid || !(bool) $user['is_verified']) {
            $limiter->hit($emailIpKey, self::RATE_LIMIT_WINDOW_SECONDS);
            $limiter->hit($ipKey, self::RATE_LIMIT_WINDOW_SECONDS);

            Session::setFlash('danger', 'Email atau password salah, atau akun belum diverifikasi.');
            $this->redirect('/login');
        }

        $limiter->clear($emailIpKey);

        Session::loginUser($user);
        Security::regenerateCsrfToken();

        $this->redirect($this->dashboardPathForRole((string) ($user['role_slug'] ?? $user['role'] ?? 'user')));
    }

    public function register(): void
    {
        $this->verifyCsrfOrFail('/register');

        $limiter = new RateLimiter();
        $ipKey = 'register_ip:' . RateLimiter::clientIp();

        if ($limiter->tooManyAttempts($ipKey, self::REGISTER_MAX_PER_IP)) {
            Session::setFlash('danger', 'Terlalu banyak percobaan registrasi. Silakan coba lagi dalam beberapa menit.');
            $this->redirect('/register');
        }

        $name = Security::sanitizeString((string) ($_POST['name'] ?? ''));
        $email = Security::sanitizeEmail((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

        // Public registration is strictly restricted to standard 'user' accounts.
        $role = 'user';

        if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            Session::setFlash('danger', 'Nama, email valid, dan password minimal 6 karakter wajib diisi.');
            $this->redirect('/register');
        }

        if ($password !== $passwordConfirmation) {
            Session::setFlash('danger', 'Konfirmasi password tidak cocok dengan password.');
            $this->redirect('/register');
        }

        $limiter->hit($ipKey, self::RATE_LIMIT_WINDOW_SECONDS);

        // Hash before checking email existence to keep registration response timing uniform.
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $userModel = new User();

        if (!$userModel->existsByEmail($email)) {
            $verificationCode = bin2hex(random_bytes(32));

            $userModel->create($name, $email, $hashedPassword, $role, $verificationCode);

            // Never expose verification tokens in HTTP responses.
            // In local development, log the link server-side so developers can test without SMTP.
            if (Env::get('APP_ENV', 'production') === 'local') {
                $appUrl = rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/');
                $verifyUrl = $appUrl . '/verify?code=' . urlencode($verificationCode);
                error_log('[local email verification] ' . $email . ' => ' . $verifyUrl);
            }
        }

        Security::regenerateCsrfToken();

        // Always return the same generic message to prevent email enumeration.
        Session::setFlash('success', 'Jika email belum terdaftar, instruksi verifikasi akan dikirim ke email Anda.');
        $this->redirect('/login');
    }

    public function verify(): void
    {
        $limiter = new RateLimiter();
        $ipKey = 'verify_ip:' . RateLimiter::clientIp();

        if ($limiter->tooManyAttempts($ipKey, self::VERIFY_MAX_PER_IP)) {
            Session::setFlash('danger', 'Terlalu banyak percobaan verifikasi. Silakan coba lagi dalam beberapa menit.');
            $this->redirect('/login');
        }

        $code = trim((string) ($_GET['code'] ?? ''));
        if ($code === '') {
            $limiter->hit($ipKey, self::RATE_LIMIT_WINDOW_SECONDS);
            Session::setFlash('danger', 'Kode verifikasi tidak ditemukan.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByVerificationCode($code);

        if ($user === null) {
            $limiter->hit($ipKey, self::RATE_LIMIT_WINDOW_SECONDS);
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
