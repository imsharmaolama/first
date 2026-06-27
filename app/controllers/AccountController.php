<?php
class AccountController extends Controller
{
    public function loginForm(): void
    {
        if (auth_user()) { redirect('account'); }
        $this->view('account/login', ['pageTitle' => 'Sign In']);
    }

    public function login(): void
    {
        if (!csrf_verify()) { redirect('login'); }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $pass  = $_POST['password'] ?? '';

        $user = $email ? User::findByEmail($email) : null;
        if ($user && password_verify($pass, $user['password'])) {
            $this->signIn($user);
            flash('success', 'Welcome back, ' . explode(' ', $user['name'])[0] . '.');
            redirect('account');
        }

        flash('error', 'Invalid email or password.');
        redirect('login');
    }

    public function registerForm(): void
    {
        if (auth_user()) { redirect('account'); }
        $this->view('account/register', ['pageTitle' => 'Create Account']);
    }

    public function register(): void
    {
        if (!csrf_verify()) { redirect('register'); }

        $name  = trim($_POST['name'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $pass  = $_POST['password'] ?? '';
        $phone = trim($_POST['phone'] ?? '');

        if (!$name || !$email || strlen($pass) < 6) {
            flash('error', 'Please provide a name, valid email and a password of at least 6 characters.');
            redirect('register');
        }

        if (User::findByEmail($email)) {
            flash('error', 'An account with that email already exists.');
            redirect('register');
        }

        $id = User::create($name, $email, $pass, $phone ?: null);
        $this->signIn(User::find($id));
        flash('success', 'Welcome to Xclusive Couture, ' . explode(' ', $name)[0] . '.');
        redirect('account');
    }

    public function dashboard(): void
    {
        $user = $this->requireAuth();
        $orders = Order::forUser((int) $user['id']);
        $this->view('account/dashboard', [
            'pageTitle' => 'My Account',
            'user'      => $user,
            'orders'    => array_slice($orders, 0, 3),
            'orderCount'=> count($orders),
        ]);
    }

    public function orders(): void
    {
        $user = $this->requireAuth();
        $this->view('account/orders', [
            'pageTitle' => 'My Orders',
            'user'      => $user,
            'orders'    => Order::forUser((int) $user['id']),
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        flash('success', 'You have been signed out.');
        redirect('/');
    }

    private function signIn(array $user): void
    {
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'] ?? null,
        ];
        session_regenerate_id(true);
    }
}
