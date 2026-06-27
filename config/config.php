<?php
/**
 * Xclusive Couture - Global Application Configuration
 * ---------------------------------------------------
 * Edit the values below after uploading to Hostinger.
 * Everything the app needs to run lives in this file.
 */

/* ----------------------------------------------------------------
 |  ENVIRONMENT
 |  Set APP_DEBUG to false on the live (production) site.
 * ---------------------------------------------------------------- */
define('APP_NAME',  'Xclusive Couture');
define('APP_DEBUG', true);

/* ----------------------------------------------------------------
 |  SITE URL
 |  Leave BASE_URL empty to let the app auto-detect it.
 |  If your store lives in a sub-folder, set it e.g. '/shop'.
 * ---------------------------------------------------------------- */
define('BASE_URL', ''); // auto-detected when empty

/* ----------------------------------------------------------------
 |  DATABASE (Hostinger -> hPanel -> MySQL Databases)
 * ---------------------------------------------------------------- */
define('DB_HOST', 'localhost');
define('DB_NAME', 'xclusive_couture');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/* ----------------------------------------------------------------
 |  3D ICONS (https://3dicons.co)
 |  We ONLY use 3D icons - never flat icons.
 |  Download the "dynamic-clay" / "dynamic-color" PNG pack from
 |  3dicons.co and drop the PNGs into /assets/icons/ , OR point
 |  ICON_BASE_URL at a CDN that mirrors the pack.
 |  The icon() helper builds: ICON_BASE_URL . name . ICON_EXT
 * ---------------------------------------------------------------- */
define('ICON_BASE_URL', '/assets/icons/'); // used only when ICON_SOURCE = 'pack'
define('ICON_EXT', '.png');
define('ICON_SOURCE', 'svg');               // 'svg' = built-in 3D icons, 'pack' = official 3dicons.co PNGs
define('ICON_STYLE', 'dynamic-clay');       // documentation reference only

/* ----------------------------------------------------------------
 |  STORE
 * ---------------------------------------------------------------- */
define('CURRENCY', 'USD');
define('CURRENCY_SIGN', '$');
define('FREE_SHIPPING_THRESHOLD', 150);
define('FLAT_SHIPPING_RATE', 9.95);
define('TAX_RATE', 0.00); // 0.08 = 8%

/* ----------------------------------------------------------------
 |  SECURITY
 * ---------------------------------------------------------------- */
define('SESSION_NAME', 'xclusive_sess');

/* Error reporting toggled by APP_DEBUG */
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

date_default_timezone_set('UTC');
