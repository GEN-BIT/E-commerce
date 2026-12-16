<?php
/**
 * Global site configuration
 * Stage: 2 - Database / bootstrapping
 */

// Harden session cookie behavior before the session starts
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,   // JS can't read the session cookie
        'samesite' => 'Lax',  // basic CSRF mitigation for cross-site requests
    ]);
    session_start();
}

// Detect the application's URL path from its actual location.
// This supports both XAMPP (/ecommerce) and Termux's PHP server (/).
$projectRoot = realpath(__DIR__ . '/..');
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$basePath = '';

if ($projectRoot !== false && $documentRoot !== false) {
    $documentRoot = rtrim($documentRoot, DIRECTORY_SEPARATOR);
    if ($projectRoot !== $documentRoot
        && strpos($projectRoot, $documentRoot . DIRECTORY_SEPARATOR) === 0) {
        $basePath = substr($projectRoot, strlen($documentRoot));
    }
}

define('BASE_URL', str_replace(DIRECTORY_SEPARATOR, '/', rtrim($basePath, '/')));

define('SITE_NAME', 'My Store');

// Error display - turn off in production
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/../includes/log-functions.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cart-functions.php';
require_once __DIR__ . '/../includes/order-functions.php';
require_once __DIR__ . '/../includes/review-functions.php';
require_once __DIR__ . '/../includes/wishlist-functions.php';
