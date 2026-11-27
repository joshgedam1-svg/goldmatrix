<?php
/**
 * GoldMatrix ERP - Front Controller
 */

declare(strict_types=1);

// Error reporting settings based on environment
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Determine Project Base Directory safely (works whether index.php is in public_html/ or public_html/public/)
$baseDir = null;
if (file_exists(__DIR__ . '/app/Autoloader.php')) {
    $baseDir = __DIR__;
} elseif (file_exists(dirname(__DIR__) . '/app/Autoloader.php')) {
    $baseDir = dirname(__DIR__);
} else {
    $baseDir = is_dir(__DIR__ . '/app') ? __DIR__ : dirname(__DIR__);
}

// Load environment configuration manually if .env exists
$envFile = $baseDir . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Direct Static Asset Streaming Fallback (Guarantees images/assets load on Hostinger / Apache rewrites)
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$reqPath = urldecode((string)parse_url($requestUri, PHP_URL_PATH));
$baseFolder = parse_url($_ENV['APP_URL'] ?? '', PHP_URL_PATH) ?? '';
if ($baseFolder && strpos($reqPath, $baseFolder) === 0) {
    $reqPath = substr($reqPath, strlen($baseFolder));
}
$cleanPath = '/' . ltrim($reqPath, '/');

if (preg_match('#^/(uploads|assets)/(.*)$#i', $cleanPath)) {
    $candidates = [
        __DIR__ . $cleanPath,
        $baseDir . '/public' . $cleanPath,
        $baseDir . $cleanPath,
    ];
    foreach ($candidates as $filePath) {
        if (is_file($filePath)) {
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $mimes = [
                'png'   => 'image/png',
                'jpg'   => 'image/jpeg',
                'jpeg'  => 'image/jpeg',
                'webp'  => 'image/webp',
                'gif'   => 'image/gif',
                'svg'   => 'image/svg+xml',
                'ico'   => 'image/x-icon',
                'avif'  => 'image/avif',
                'css'   => 'text/css',
                'js'    => 'application/javascript',
                'woff'  => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf'   => 'font/ttf',
            ];
            $mime = $mimes[$ext] ?? (function_exists('mime_content_type') ? mime_content_type($filePath) : 'application/octet-stream');
            header("Content-Type: $mime");
            header("Content-Length: " . filesize($filePath));
            header("Cache-Control: public, max-age=31536000");
            header("Access-Control-Allow-Origin: *");
            readfile($filePath);
            exit;
        }
    }
}

// Enforce single canonical URL by stripping trailing slashes on all non-root GET/HEAD requests (SEO duplicate prevention)
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (in_array($requestMethod, ['GET', 'HEAD'], true) && $cleanPath !== '/' && substr($cleanPath, -1) === '/') {
    $canonicalPath = rtrim($cleanPath, '/');
    $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
    $redirectUrl = ($baseFolder ? rtrim($baseFolder, '/') : '') . $canonicalPath . $qs;
    header('Location: ' . $redirectUrl, true, 301);
    exit;
}

// Register Autoloader
require_once $baseDir . '/app/Autoloader.php';
\App\Autoloader::register();

// Security Response Headers
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("X-XSS-Protection: 1; mode=block");

// Load Global Helpers
require_once $baseDir . '/app/Helpers/functions.php';

// Configure and Start Hardened Session
if (session_status() === PHP_SESSION_NONE) {
    // Hostinger uses Nginx reverse proxy — HTTPS must be detected via forwarded headers
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (!empty($_SERVER['HTTP_X_FORWARDED_SSL'])   && $_SERVER['HTTP_X_FORWARDED_SSL']   === 'on')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

    $lifetime = (int)($_ENV['SESSION_LIFETIME'] ?? 7200);

    // Custom session save path with safe fallback to system default
    $sessionSavePath = $baseDir . '/storage/sessions';
    if (!is_dir($sessionSavePath)) {
        @mkdir($sessionSavePath, 0755, true);
    }
    if (is_dir($sessionSavePath) && is_writable($sessionSavePath)) {
        ini_set('session.save_path', $sessionSavePath);
    }
    ini_set('session.gc_maxlifetime',  (string)$lifetime);
    ini_set('session.cookie_lifetime', (string)$lifetime);
    ini_set('session.use_only_cookies','1');

    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    @session_start();
}

// Inactivity Session Timeout Verification
if (!empty($_SESSION['logged_in']) && isset($_SESSION['last_activity'])) {
    $maxLifetime = (int)($_ENV['SESSION_LIFETIME'] ?? 7200);
    if ((time() - (int)$_SESSION['last_activity']) > $maxLifetime) {
        \App\Services\AuthService::logout();
        set_flash('danger', 'Session expired due to inactivity. Please log in again.');
        redirect(admin_url('login'));
    }
}
if (!empty($_SESSION['logged_in'])) {
    $_SESSION['last_activity'] = time();
}

// Initialize Router
$router = new \App\Services\Router();

// Register Routes (Multi-path fallback resolver for various hosting setups)
$routesBase = null;
$possibleRouteDirs = [
    $baseDir . '/routes',
    $baseDir . '/Routes',
    __DIR__ . '/routes',
    dirname(__DIR__) . '/routes',
];

foreach ($possibleRouteDirs as $dir) {
    if (is_dir($dir) && file_exists($dir . '/web.php')) {
        $routesBase = rtrim($dir, '/\\');
        break;
    }
}

if ($routesBase !== null) {
    require_once $routesBase . '/web.php';
    if (file_exists($routesBase . '/admin.php')) {
        require_once $routesBase . '/admin.php';
    }
} else {
    http_response_code(500);
    echo "<div style='font-family:system-ui,-apple-system,sans-serif;max-width:720px;margin:40px auto;padding:24px;background:#FEF2F2;border:1px solid #F87171;border-radius:12px;color:#991B1B;'>";
    echo "<h2 style='margin-top:0;font-size:20px;'>⚠️ Missing 'routes' Directory on Server</h2>";
    echo "<p style='font-size:14px;line-height:1.6;'>GoldMatrix could not locate <code>routes/web.php</code> on your hosting server.</p>";
    echo "<p style='font-size:13px;'><strong>Expected Location:</strong> <code>" . htmlspecialchars($baseDir . '/routes/web.php') . "</code></p>";
    echo "<hr style='border:0;border-top:1px solid #FECACA;margin:16px 0;'>";
    echo "<p style='font-weight:600;margin-bottom:8px;'>Quick Fix Instructions:</p>";
    echo "<ul style='font-size:13.5px;line-height:1.7;padding-left:20px;margin:0;'>";
    echo "<li><strong>If using Git:</strong> Run <code>git pull origin main</code> in your server directory (<code>" . htmlspecialchars($baseDir) . "</code>).</li>";
    echo "<li><strong>If using Hostinger File Manager / FTP:</strong> Upload the <code>routes</code> folder (containing <code>web.php</code> and <code>admin.php</code>) into <code>" . htmlspecialchars($baseDir) . "</code>.</li>";
    echo "<li>Verify folder permissions are set to <code>755</code> and files to <code>644</code>.</li>";
    echo "</ul>";
    echo "</div>";
    exit;
}

// Dispatch Request
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$requestUri    = $_SERVER['REQUEST_URI'] ?? '/';

try {
    $router->dispatch($requestMethod, $requestUri);
} catch (\Throwable $e) {
    http_response_code(500);
    error_log("Unhandled Exception: " . $e->getMessage() . "\n" . $e->getTraceAsString());
    if (app_config('debug', false)) {
        echo "<div style='padding:20px;background:#Fee2e2;color:#991b1b;border:1px solid #f87171;border-radius:8px;font-family:sans-serif;'>";
        echo "<h3>Application Exception: " . htmlspecialchars($e->getMessage()) . "</h3>";
        echo "<pre style='font-size:12px;overflow:auto;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        echo "</div>";
    } else {
        echo "<!DOCTYPE html><html><head><title>500 - Server Error</title><style>body{font-family:sans-serif;text-align:center;padding:50px;background:#f8fafc;color:#1e293b;}h1{font-size:36px;margin-bottom:10px;}p{font-size:16px;color:#64748b;}</style></head><body><h1>500 - Internal Server Error</h1><p>Something went wrong on our end. Please try again later.</p></body></html>";
    }
}
