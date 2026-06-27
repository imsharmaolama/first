<?php
/**
 * Xclusive Couture - Front Controller
 * All requests are routed through this file (see .htaccess).
 */

require __DIR__ . '/config/config.php';

session_name(SESSION_NAME);
session_start();

// --- Autoload core + models --------------------------------------
require __DIR__ . '/app/core/Database.php';
require __DIR__ . '/app/core/helpers.php';
require __DIR__ . '/app/core/icons.php';
require __DIR__ . '/app/core/Router.php';
require __DIR__ . '/app/core/Controller.php';

foreach (glob(__DIR__ . '/app/models/*.php') as $model) {
    require $model;
}

// --- Resolve request path ----------------------------------------
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

// Strip the base path when the app lives in a sub-folder.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if ($scriptDir !== '/' && $scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
    $uri = substr($uri, strlen($scriptDir));
}
$uri = '/' . trim($uri, '/');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// --- Routes -------------------------------------------------------
$router = new Router();
require __DIR__ . '/app/routes.php';

$router->dispatch($method, $uri);
