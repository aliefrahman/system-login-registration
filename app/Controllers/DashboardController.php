<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $target = Session::userRole() === 'admin' ? '/admin/dashboard' : '/user/dashboard';
        $this->redirect($target);
    }

    public function admin(): void
    {
        $this->requireRole('admin');

        $userModel = new User();
        $totalUsers = $userModel->countAll();

        $this->view('dashboard/admin', [
            'title' => 'Admin Dashboard',
            'name' => (string) Session::get('name', 'Admin'),
            'email' => (string) Session::get('email', ''),
            'totalUsers' => $totalUsers,
            'flash' => Session::pullFlash(),
        ], 'main');
    }

    public function user(): void
    {
        $this->requireRole('user');

        $this->view('dashboard/user', [
            'title' => 'User Dashboard',
            'name' => (string) Session::get('name', 'User'),
            'email' => (string) Session::get('email', ''),
            'flash' => Session::pullFlash(),
        ], 'main');
    }
}
