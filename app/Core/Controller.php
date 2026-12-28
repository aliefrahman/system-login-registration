<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'main'): void
    {
        $viewsDir = dirname(__DIR__) . '/Views';
        $viewFile = $viewsDir . '/' . ltrim($view, '/') . '.php';

        if (!is_file($viewFile)) {
            throw new RuntimeException("View tidak ditemukan: {$view}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = $viewsDir . '/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new RuntimeException("Layout tidak ditemukan: {$layout}");
        }

        require $layoutFile;
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit();
    }

    protected function verifyCsrfOrFail(string $fallbackPath = '/'): void
    {
        $token = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null;
        if (!Security::verifyCsrfToken($token)) {
            Session::setFlash('danger', 'CSRF token tidak valid. Silakan coba lagi.');
            $this->redirect($fallbackPath);
        }
    }

    protected function requireAuth(): void
    {
        if (!Session::isAuthenticated()) {
            Session::setFlash('warning', 'Silakan login terlebih dahulu.');
            $this->redirect('/login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireAuth();
        if (Session::userRole() !== $role) {
            $redirectPath = Session::userRole() === 'admin' ? '/admin/dashboard' : '/user/dashboard';
            Session::setFlash('danger', 'Anda tidak memiliki akses ke halaman tersebut.');
            $this->redirect($redirectPath);
        }
    }
}
