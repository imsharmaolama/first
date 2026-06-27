<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'pageTitle'  => null,
            'categories' => Category::withCounts(),
            'featured'   => Product::featured(8),
            'newest'     => Product::newest(4),
        ]);
    }

    public function newsletter(): void
    {
        if (!csrf_verify()) { redirect('/'); }
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        if ($email) {
            Setting::subscribe($email);
            flash('success', 'Welcome to the atelier - you are subscribed.');
        } else {
            flash('error', 'Please enter a valid email address.');
        }
        redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }
}
