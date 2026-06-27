<?php
/**
 * Global helper functions used across views and controllers.
 */

/** Auto-detect the application base URL (works in sub-folders too). */
function base_url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        if (BASE_URL !== '') {
            $base = rtrim(BASE_URL, '/');
        } else {
            $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            $base = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
        }
    }
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

/** Build an asset URL. */
function asset(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

/**
 * Render a 3D icon (3dicons.co aesthetic). NEVER a flat icon.
 *
 * ICON_SOURCE = 'svg'  -> inline dimensional SVG (default, no dependencies)
 * ICON_SOURCE = 'pack' -> <img> from the official 3dicons.co CC0 PNG pack
 *                         placed in ICON_BASE_URL (filenames match names).
 */
function icon(string $name, int $size = 32, string $class = '', string $alt = ''): string
{
    $alt = $alt !== '' ? $alt : ucwords(str_replace(['-', '_'], ' ', $name));

    if (defined('ICON_SOURCE') && ICON_SOURCE === 'pack') {
        $src = rtrim(ICON_BASE_URL, '/') . '/' . $name . ICON_EXT;
        if (!preg_match('#^https?://#', $src)) {
            $src = base_url(ltrim($src, '/'));
        }
        return sprintf(
            '<img src="%s" width="%d" height="%d" class="icon3d %s" alt="%s" loading="lazy" decoding="async">',
            e($src), $size, $size, e($class), e($alt)
        );
    }

    return render_icon($name, $size, $class, e($alt));
}

/** Escape HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Format a price with the configured currency. */
function money(float|int|string $amount): string
{
    return CURRENCY_SIGN . number_format((float) $amount, 2);
}

/** Old form value helper. */
function old(string $key, string $default = ''): string
{
    return e($_SESSION['_old'][$key] ?? $default);
}

/** Create a slug from a string. */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/** Redirect helper. */
function redirect(string $path): void
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : base_url($path)));
    exit;
}

/** CSRF token. */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $token = $_POST['_csrf'] ?? '';
    return is_string($token) && hash_equals($_SESSION['_csrf'] ?? '', $token);
}

/** Flash messages. */
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

/** Logged-in customer. */
function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Logged-in admin. */
function admin_user(): ?array
{
    return $_SESSION['admin'] ?? null;
}

/** Total items in cart. */
function cart_count(): int
{
    $count = 0;
    foreach (($_SESSION['cart'] ?? []) as $line) {
        $count += (int) ($line['qty'] ?? 0);
    }
    return $count;
}
