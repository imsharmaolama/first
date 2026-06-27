<?php
/**
 * Base Controller - view rendering with shared layouts.
 */
abstract class Controller
{
    /** Render a storefront view wrapped in the main layout. */
    protected function view(string $template, array $data = [], string $layout = 'main'): void
    {
        $this->renderWithLayout('storefront', $template, $data, $layout);
    }

    /** Render an admin view wrapped in the admin layout. */
    protected function adminView(string $template, array $data = [], string $layout = 'admin'): void
    {
        $this->renderWithLayout('admin', $template, $data, $layout);
    }

    private function renderWithLayout(string $area, string $template, array $data, string $layout): void
    {
        extract($data, EXTR_SKIP);

        $viewsRoot = dirname(__DIR__) . '/views';
        $viewFile  = $viewsRoot . '/' . $template . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View not found: ' . e($template);
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = $viewsRoot . '/layouts/' . $layout . '.php';
        if (is_file($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /** Output JSON. */
    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit;
    }

    /** Require an authenticated customer. */
    protected function requireAuth(): array
    {
        $user = auth_user();
        if (!$user) {
            flash('error', 'Please sign in to continue.');
            redirect('login');
        }
        return $user;
    }

    /** Require an authenticated admin. */
    protected function requireAdmin(): array
    {
        $admin = admin_user();
        if (!$admin) {
            redirect('admin/login');
        }
        return $admin;
    }
}
