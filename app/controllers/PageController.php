<?php
class PageController extends Controller
{
    public function show(string $slug): void
    {
        $pages = ['about', 'contact', 'shipping', 'privacy'];
        if (!in_array($slug, $pages, true)) {
            $this->notFound();
            return;
        }

        $titles = [
            'about'    => 'Our Story',
            'contact'  => 'Contact Us',
            'shipping' => 'Shipping & Returns',
            'privacy'  => 'Privacy Policy',
        ];

        $this->view('pages/' . $slug, [
            'pageTitle' => $titles[$slug],
            'heading'   => $titles[$slug],
        ]);
    }

    public function contact(): void
    {
        if (!csrf_verify()) { redirect('page/contact'); }

        $name    = trim($_POST['name'] ?? '');
        $email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $subject = trim($_POST['subject'] ?? '');
        $body    = trim($_POST['body'] ?? '');

        if ($name && $email && $body) {
            Setting::message($name, $email, $subject ?: null, $body);
            flash('success', 'Thank you - our team will reply within 24 hours.');
        } else {
            flash('error', 'Please complete all required fields.');
        }
        redirect('page/contact');
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->view('pages/404', ['pageTitle' => 'Page Not Found', 'heading' => 'Page Not Found']);
    }
}
