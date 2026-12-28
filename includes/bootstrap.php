<?php
declare(strict_types=1);

/**
 * Loaded first by every page: config, error handling, session, security headers.
 */

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';

/* ------------------------------------------------------------ errors */
error_reporting(E_ALL);
ini_set('display_errors', APP_ENV === 'production' ? '0' : '1');
ini_set('log_errors', '1');

/* ---------------------------------------------------------- includes */
require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/cart.php';
require __DIR__ . '/components.php';

/* ----------------------------------------------------------- session */
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');     // refuse session IDs the server didn't create
    ini_set('session.use_only_cookies', '1');
    session_name('flash_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,                      // JavaScript cannot read the cookie
        'samesite' => 'Lax',                     // blocks most cross-site request forgery
    ]);
    session_start();
}

/* -------------------------------------------------- security headers */
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; "
    . "style-src 'self' 'unsafe-inline'; script-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
if (is_https()) {
    header('Strict-Transport-Security: max-age=31536000');
}
