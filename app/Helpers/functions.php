<?php
/**
 * GoldMatrix ERP - Global Helper Functions
 */

if (!function_exists('app_config')) {
    function app_config(string $key, $default = null) {
        static $config = null;
        if ($config === null) {
            $config = require __DIR__ . '/../../config/app.php';
        }
        return $config[$key] ?? $default;
    }
}

if (!function_exists('site_url')) {
    function site_url(string $path = ''): string {
        if (!empty($_SERVER['HTTP_HOST'])) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $baseUrl = $scheme . $_SERVER['HTTP_HOST'];
        } else {
            $baseUrl = app_config('url', 'http://localhost:8085');
        }
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('admin_url')) {
    function admin_url(string $path = ''): string {
        return site_url('admin/' . ltrim($path, '/'));
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string {
        $cleanPath = ltrim($path, '/');
        // If path already starts with 'assets/', avoid duplication
        if (strpos($cleanPath, 'assets/') === 0) {
            return site_url($cleanPath);
        }
        return site_url('assets/' . $cleanPath);
    }
}

if (!function_exists('e')) {
    function e(?string $value): string {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('fix_software_typo')) {
    function fix_software_typo(?string $value): string {
        if ($value === null || $value === '') {
            return '';
        }
        return preg_replace_callback('/\bsoftwere\b/i', static function (array $m): string {
            $word = $m[0];
            if ($word === strtoupper($word)) {
                return 'SOFTWARE';
            }
            if ($word === strtolower($word)) {
                return 'software';
            }
            return 'Software';
        }, $value) ?? $value;
    }
}

if (!function_exists('clean_brand_spelling')) {
    function clean_brand_spelling(?string $value): string {
        if ($value === null || $value === '') {
            return '';
        }
        $value = fix_software_typo($value);
        $value = preg_replace_callback('/\bheadquarter\b/i', static function (array $m): string {
            $w = $m[0];
            if ($w === strtoupper($w)) return 'HEADQUARTERS';
            if ($w === strtolower($w)) return 'headquarters';
            return 'Headquarters';
        }, $value) ?? $value;
        $value = preg_replace('/Girvi\s*\(\s+Mortgage\)/i', 'Girvi (Mortgage)', $value) ?? $value;
        $value = preg_replace('/and\s*\+\s*e-invoicing/i', 'and e-invoicing', $value) ?? $value;
        $value = preg_replace('/Royal\s*-\s*sahrajah/i', 'Royal - Sharjah', $value) ?? $value;
        $value = preg_replace_callback('/\bjewelers\b/i', static function (array $m): string {
            return ($m[0] === strtoupper($m[0])) ? 'JEWELLERS' : (($m[0][0] === 'J') ? 'Jewellers' : 'jewellers');
        }, $value) ?? $value;
        $value = preg_replace_callback('/(?<![\/\-_])\bjewelry\b(?![\/\-_\.])/i', static function (array $m): string {
            if ($m[0] === strtoupper($m[0])) return 'JEWELLERY';
            if ($m[0][0] === 'J') return 'Jewellery';
            return 'jewellery';
        }, $value) ?? $value;
        $value = preg_replace('/(?<![\/\-_])(?<!AM\s)(?<!PM\s)\bGST\b(?![\/\-_\.])/i', 'Tax', $value) ?? $value;
        return $value;
    }
}

if (!function_exists('normalize_uae_phones')) {
    function normalize_uae_phones(?string $value): string {
        if ($value === null || $value === '') {
            return '';
        }
        $replacements = [
            '+91 92703 69937' => '+971 502743168',
            '+91 9270369937'  => '+971 502743168',
            '+919270369937'   => '+971502743168',
            '919270369937'    => '971502743168',
            '+971 56 324 0319' => '+971 502743168',
            '+971563240319'   => '+971502743168',
            '971563240319'    => '971502743168',
            '+971 52 704 2689' => '+971 527042669',
            '+971527042689'   => '+971527042669',
            '971527042689'    => '971527042669',
            '+971 50 274 3168' => '+971 502743168',
            '+919876543210'   => '+971502743168',
            '919876543210'    => '971502743168',
        ];
        return strtr($value, $replacements);
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return empty($text) ? 'n-a' : $text;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        // Always write to session so it persists
        $_SESSION['_csrf_last_seen'] = time();
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token(?string $token): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // If no token in session but user is logged in, regenerate (session was reset by server GC)
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            return false; // Still fail this request — next submit will work
        }
        if (empty($token)) {
            return false;
        }
        return hash_equals((string)$_SESSION['csrf_token'], (string)$token);
    }
}

if (!function_exists('clean_flash_message')) {
    function clean_flash_message(?string $message): string {
        if ($message === null || $message === '') {
            return '';
        }
        // Strip common leading emojis and symbols (e.g. ✅, ❌, ⚠️, ⚡, 🎉, 🗑️, 📋, etc.)
        $clean = preg_replace('/^[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE00}-\x{FE0F}\x{200D}\x{20E3}\x{2190}-\x{21FF}\x{2900}-\x{297F}\x{2B00}-\x{2BFF}\s]+/u', '', $message);
        return $clean !== null && $clean !== '' ? trim($clean) : trim($message);
    }
}

if (!function_exists('set_flash')) {
    function set_flash(string $type, string $message): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'][$type] = clean_flash_message($message);
    }
}

if (!function_exists('get_flash')) {
    function get_flash(string $type): ?string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['flash'][$type])) {
            $msg = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return clean_flash_message($msg);
        }
        return null;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url, int $statusCode = 302): void {
        if (strpos($url, 'http://') !== 0 && strpos($url, 'https://') !== 0) {
            $url = site_url($url);
        }
        header("Location: " . $url, true, $statusCode);
        exit;
    }
}

if (!function_exists('view')) {
    function view(string $path, array $data = []): void {
        extract($data);
        $viewFile = __DIR__ . '/../../views/' . str_replace('.', '/', $path) . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            throw new Exception("View file [{$path}] not found at {$viewFile}");
        }
    }
}

if (!function_exists('admin_view')) {
    function admin_view(string $path, array $data = []): void {
        $contentFile = __DIR__ . '/../../views/' . str_replace('.', '/', $path) . '.php';
        $data['contentFile'] = $contentFile;
        view('admin.layouts.app', $data);
    }
}

if (!function_exists('sanitize_input')) {
    function sanitize_input($data) {
        if (is_array($data)) {
            return array_map('sanitize_input', $data);
        }
        return trim(htmlspecialchars(strip_tags((string)$data), ENT_QUOTES, 'UTF-8'));
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $default = null) {
        static $settings = null;
        if ($settings === null) {
            try {
                $db = \App\Services\Database::getInstance();
                $rows = $db->fetchAll("SELECT setting_key, setting_value FROM settings");
                $settings = [];
                foreach ($rows as $row) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
            } catch (\Exception $e) {
                $settings = [];
            }
        }
        $val = $settings[$key] ?? $default;
        return is_string($val) ? clean_brand_spelling(normalize_uae_phones($val)) : $val;
    }
}

if (!function_exists('get_supported_languages')) {
    function get_supported_languages(): array {
        return [
            'en'    => ['code' => 'en',    'name' => 'English',    'native' => 'English',    'flag' => '🇬🇧', 'flag_code' => 'gb', 'flag_img' => 'https://flagcdn.com/w40/gb.png', 'dir' => 'ltr', 'country' => 'Global'],
            'ar'    => ['code' => 'ar',    'name' => 'Arabic',     'native' => 'العربية',     'flag' => '🇦🇪', 'flag_code' => 'ae', 'flag_img' => 'https://flagcdn.com/w40/ae.png', 'dir' => 'rtl', 'country' => 'UAE & Middle East'],
            'hi'    => ['code' => 'hi',    'name' => 'Hindi',      'native' => 'हिन्दी',      'flag' => '🇮🇳', 'flag_code' => 'in', 'flag_img' => 'https://flagcdn.com/w40/in.png', 'dir' => 'ltr', 'country' => 'India'],
            'gu'    => ['code' => 'gu',    'name' => 'Gujarati',   'native' => 'ગુજરાતી',    'flag' => '🇮🇳', 'flag_code' => 'in', 'flag_img' => 'https://flagcdn.com/w40/in.png', 'dir' => 'ltr', 'country' => 'Surat & Gujarat'],
            'ta'    => ['code' => 'ta',    'name' => 'Tamil',      'native' => 'தமிழ்',      'flag' => '🇮🇳', 'flag_code' => 'in', 'flag_img' => 'https://flagcdn.com/w40/in.png', 'dir' => 'ltr', 'country' => 'Chennai & South India'],
            'fr'    => ['code' => 'fr',    'name' => 'French',     'native' => 'Français',   'flag' => '🇫🇷', 'flag_code' => 'fr', 'flag_img' => 'https://flagcdn.com/w40/fr.png', 'dir' => 'ltr', 'country' => 'France & Europe'],
            'es'    => ['code' => 'es',    'name' => 'Spanish',    'native' => 'Español',    'flag' => '🇪🇸', 'flag_code' => 'es', 'flag_img' => 'https://flagcdn.com/w40/es.png', 'dir' => 'ltr', 'country' => 'Spain & Americas'],
            'de'    => ['code' => 'de',    'name' => 'German',     'native' => 'Deutsch',    'flag' => '🇩🇪', 'flag_code' => 'de', 'flag_img' => 'https://flagcdn.com/w40/de.png', 'dir' => 'ltr', 'country' => 'Germany & Swiss'],
            'ru'    => ['code' => 'ru',    'name' => 'Russian',    'native' => 'Русский',    'flag' => '🇷🇺', 'flag_code' => 'ru', 'flag_img' => 'https://flagcdn.com/w40/ru.png', 'dir' => 'ltr', 'country' => 'CIS & Eurasia'],
            'zh-CN' => ['code' => 'zh-CN', 'name' => 'Chinese',    'native' => '简体中文',    'flag' => '🇨🇳', 'flag_code' => 'cn', 'flag_img' => 'https://flagcdn.com/w40/cn.png', 'dir' => 'ltr', 'country' => 'Hong Kong & China'],
        ];
    }
}

if (!function_exists('get_active_language')) {
    function get_active_language(): string {
        // 1. Query parameter ?lang=
        if (!empty($_GET['lang'])) {
            $code = strtolower(trim((string)$_GET['lang']));
            $supported = get_supported_languages();
            if (isset($supported[$code])) {
                return $code;
            }
        }
        // 2. Cookie site_lang or googtrans
        if (!empty($_COOKIE['site_lang'])) {
            $code = strtolower(trim((string)$_COOKIE['site_lang']));
            $supported = get_supported_languages();
            if (isset($supported[$code])) {
                return $code;
            }
        }
        if (!empty($_COOKIE['googtrans'])) {
            $parts = explode('/', trim($_COOKIE['googtrans'], '/'));
            if (count($parts) >= 2) {
                $target = $parts[1];
                $supported = get_supported_languages();
                if (isset($supported[$target])) {
                    return $target;
                }
            }
        }
        // 3. Default from settings
        return setting('default_language', 'en');
    }
}

if (!function_exists('get_enabled_languages')) {
    function get_enabled_languages(): array {
        $all = get_supported_languages();
        $enabledStr = setting('enabled_languages', 'en,ar,hi,gu,ta,fr,es,de,ru,zh-CN');
        $enabledKeys = array_map('trim', explode(',', (string)$enabledStr));
        $result = [];
        foreach ($enabledKeys as $key) {
            if (isset($all[$key])) {
                $result[$key] = $all[$key];
            }
        }
        if (empty($result)) {
            $result['en'] = $all['en'];
        }
        return $result;
    }
}

if (!function_exists('compress_and_save_image')) {
    /**
     * Compress, resize, and optimize an uploaded image to lightweight WebP/JPEG
     * Converts heavy 5-10MB images into crisp, fast-loading 80-250KB files
     */
    function compress_and_save_image(string $tmpPath, string $targetPath, string $ext, int $maxWidth = 1920, int $maxHeight = 1920, int $quality = 82): bool {
        if (!extension_loaded('gd')) {
            return @move_uploaded_file($tmpPath, $targetPath);
        }

        $info = @getimagesize($tmpPath);
        if (!$info) {
            return @move_uploaded_file($tmpPath, $targetPath);
        }

        $origWidth = $info[0];
        $origHeight = $info[1];
        $mime = $info['mime'] ?? '';

        $srcImg = null;
        switch ($mime) {
            case 'image/jpeg':
            case 'image/pjpeg':
                $srcImg = @imagecreatefromjpeg($tmpPath);
                break;
            case 'image/png':
                $srcImg = @imagecreatefrompng($tmpPath);
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    $srcImg = @imagecreatefromwebp($tmpPath);
                }
                break;
            case 'image/avif':
                if (function_exists('imagecreatefromavif')) {
                    $srcImg = @imagecreatefromavif($tmpPath);
                }
                break;
            case 'image/gif':
                $srcImg = @imagecreatefromgif($tmpPath);
                break;
            default:
                break;
        }

        if (!$srcImg) {
            return @move_uploaded_file($tmpPath, $targetPath);
        }

        // Calculate proportional downscaling if image exceeds max bounds
        $scale = 1.0;
        if ($origWidth > $maxWidth || $origHeight > $maxHeight) {
            $scale = min($maxWidth / $origWidth, $maxHeight / $origHeight);
        }
        $newWidth = max(1, (int)round($origWidth * $scale));
        $newHeight = max(1, (int)round($origHeight * $scale));

        // Create target canvas
        $dstImg = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve alpha transparency for PNG / WebP / GIF / AVIF
        if (in_array($mime, ['image/png', 'image/webp', 'image/gif', 'image/avif'], true)) {
            imagealphablending($dstImg, false);
            imagesavealpha($dstImg, true);
            $transparent = imagecolorallocatealpha($dstImg, 0, 0, 0, 127);
            imagefilledrectangle($dstImg, 0, 0, $newWidth, $newHeight, $transparent);
        }

        // High quality bicubic resampling
        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        // Save output format
        $targetExt = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
        $saved = false;

        if ($targetExt === 'webp' && function_exists('imagewebp')) {
            $saved = @imagewebp($dstImg, $targetPath, $quality);
        } elseif (in_array($targetExt, ['jpg', 'jpeg'], true)) {
            $saved = @imagejpeg($dstImg, $targetPath, $quality);
        } elseif ($targetExt === 'png') {
            $saved = @imagepng($dstImg, $targetPath, 8);
        } elseif ($targetExt === 'gif') {
            $saved = @imagegif($dstImg, $targetPath);
        } else {
            $saved = @imagejpeg($dstImg, $targetPath, $quality);
        }

        @imagedestroy($srcImg);
        @imagedestroy($dstImg);

        if (!$saved) {
            return @move_uploaded_file($tmpPath, $targetPath);
        }

        return true;
    }
}

if (!function_exists('secure_upload_image')) {
    /**
     * Upload an image securely with binary MIME inspection, automatic compression & WebP optimization
     */
    function secure_upload_image(string $field, string $subfolder = 'general', array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif', 'svg', 'ico'], int $maxBytes = 10485760): ?string {
        if (empty($_FILES[$field]['name']) || empty($_FILES[$field]['tmp_name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmpPath = $_FILES[$field]['tmp_name'];
        if (!is_uploaded_file($tmpPath) || filesize($tmpPath) > $maxBytes) {
            return null;
        }

        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions, true)) {
            return null;
        }

        // Deep binary MIME type inspection via fileinfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);

        $allowedMimes = [
            'jpg'  => ['image/jpeg', 'image/pjpeg'],
            'jpeg' => ['image/jpeg', 'image/pjpeg'],
            'png'  => ['image/png'],
            'webp' => ['image/webp'],
            'gif'  => ['image/gif'],
            'avif' => ['image/avif', 'image/heif'],
            'ico'  => ['image/x-icon', 'image/vnd.microsoft.icon'],
            'svg'  => ['image/svg+xml', 'image/svg', 'text/xml', 'text/plain', 'application/xml'],
        ];

        if (!isset($allowedMimes[$ext]) || !in_array($mime, $allowedMimes[$ext], true)) {
            return null;
        }

        // SVG XSS Protection: Inspect contents for script tags, event handlers, or foreign objects
        if ($ext === 'svg') {
            $svgContent = (string)file_get_contents($tmpPath);
            if (stripos($svgContent, '<svg') === false) {
                return null;
            }
            if (preg_match('/<script|onload\s*=|onerror\s*=|onclick\s*=|javascript:|<foreignObject/i', $svgContent)) {
                return null; // Malicious SVG blocked
            }
        }

        $upDir = dirname(__DIR__, 2) . '/public/uploads/' . preg_replace('/[^a-zA-Z0-9_\-]/', '', $subfolder) . '/';
        if (!is_dir($upDir)) {
            @mkdir($upDir, 0755, true);
        }

        // For rasters (jpg, jpeg, png, webp), compress to modern high-speed WebP format
        $targetExt = $ext;
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) && function_exists('imagewebp') && $ext !== 'svg' && $ext !== 'ico' && $ext !== 'gif') {
            $targetExt = 'webp';
        }

        $filename = $subfolder . '_' . bin2hex(random_bytes(8)) . '.' . $targetExt;
        $targetPath = $upDir . $filename;

        $saved = false;
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'], true) && extension_loaded('gd') && $ext !== 'svg' && $ext !== 'ico') {
            $saved = compress_and_save_image($tmpPath, $targetPath, $targetExt, 1920, 1920, 82);
        } else {
            $saved = move_uploaded_file($tmpPath, $targetPath);
        }

        if ($saved) {
            // Also mirror to root uploads/ if directory exists
            $rootUpDir = dirname(__DIR__, 2) . '/uploads/' . preg_replace('/[^a-zA-Z0-9_\-]/', '', $subfolder) . '/';
            if (!is_dir($rootUpDir)) {
                @mkdir($rootUpDir, 0755, true);
            }
            @copy($targetPath, $rootUpDir . $filename);

            return '/uploads/' . $subfolder . '/' . $filename;
        }

        return null;
    }
}
