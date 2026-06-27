<?php
namespace Admin;

use Controller;
use Admin as AdminModel;

class AuthController extends Controller
{
    public function redirect(): void
    {
        \redirect(\admin_user() ? 'admin/dashboard' : 'admin/login');
    }

    public function loginForm(): void
    {
        if (\admin_user()) { \redirect('admin/dashboard'); }
        $this->adminView('admin/login', ['pageTitle' => 'Sign In'], 'blank');
    }

    public function login(): void
    {
        if (!\csrf_verify()) { \redirect('admin/login'); }

        $email = \filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $pass  = $_POST['password'] ?? '';

        $admin = $email ? AdminModel::findByEmail($email) : null;
        if ($admin && \password_verify($pass, $admin['password'])) {
            $_SESSION['admin'] = [
                'id'    => (int) $admin['id'],
                'name'  => $admin['name'],
                'email' => $admin['email'],
            ];
            \session_regenerate_id(true);
            \redirect('admin/dashboard');
        }

        \flash('error', 'Invalid administrator credentials.');
        \redirect('admin/login');
    }

    public function logout(): void
    {
        unset($_SESSION['admin']);
        \redirect('admin/login');
    }
}
