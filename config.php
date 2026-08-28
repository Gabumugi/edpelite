<?php

// ========================================================================
//  MODERN, PROFESSIONAL & SECURE CONFIGURATION
// ========================================================================

declare(strict_types=1);

// --- 1. Load Environment Variables from .env file ---
// This ensures sensitive data (like DB passwords) is kept out of version control.
$env_file = __DIR__ . '/.env';
if (file_exists($env_file)) {
    $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        // Remove surrounding quotes from value
        if (substr($value, 0, 1) == '"' && substr($value, -1) == '"') {
            $value = substr($value, 1, -1);
        }
        putenv(sprintf('%s=%s', $name, $value));
    }
}

// --- 2. Core Application Constants ---
define('ENVIRONMENT', getenv('ENVIRONMENT') ?: 'production'); // Default to 'production' for safety
define('APP_URL', rtrim((string) (getenv('APP_URL') ?: ''), '/'));

// --- 3. Error Reporting ---
// Professional setup: Show errors in development, log them in production.
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    // For a managed server, you might not need to set the path.
    // ini_set('error_log', __DIR__ . '/logs/php_error.log');
}

// --- 4. Timezone ---
date_default_timezone_set('Africa/Nairobi'); // Set to your primary timezone

// --- 5. Path Constants (Reliable and server-agnostic) ---
define('BASE_PATH', __DIR__);
define('INCLUDE_PATH', BASE_PATH . '/include');
define('ASSETS_PATH', BASE_PATH . '/assets'); // Corrected typo from 'assests'
define('CSS_PATH', BASE_PATH . '/css');
define('JS_PATH', BASE_PATH . '/javascript');
define('IMAGES_PATH', BASE_PATH . '/images');

// --- 6. Database Connection Constants (Loaded securely from .env) ---
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');
define('DB_DSN', "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET);

// --- 7. Site Information Constants ---
define('SITE_NAME', getenv('SITE_NAME') ?: 'Adept Training Center');
define('SITE_EMAIL', getenv('SITE_EMAIL') ?: '');
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: '');

// --- 8. Secure Session Configuration ---
// Call this function before any output if a page needs sessions.
function start_secure_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        $protocol_secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 3600, // 1 hour
            'path' => '/',
            'domain' => '', // Let the browser decide based on the request
            'secure' => $protocol_secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_name('AdeptSecureSession'); // A more unique session name
        session_start();
    }
}

// ========================================================================
//  HELPER FUNCTIONS
// ========================================================================

/**
 * Escapes HTML for safe output. A best-practice wrapper.
 * @param string|null $string The string to escape.
 * @return string The escaped string.
 */
function html_escape(?string $string): string {
    return htmlspecialchars($string ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirects to a given URL and terminates the script.
 * @param string $url The URL to redirect to.
 */
function redirect(string $url): void {
    header("Location: " . $url);
    exit;
}

/**
 * Generates a full, canonical URL for a site path. Essential for SEO.
 * @param string $path The path relative to the site root (e.g., '/courses/math').
 * @return string The full URL.
 */
function site_url(string $path = ''): string {
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Generates a full URL for an asset (CSS, JS, image).
 * @param string $path The path relative to the site root (e.g., 'css/style.css').
 * @return string The full URL to the asset.
 */
function asset_url(string $path = ''): string {
    return APP_URL . '/' . ltrim($path, '/');
}