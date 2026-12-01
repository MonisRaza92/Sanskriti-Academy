<?php
/**
 * Core Security Helper
 * Handles CSRF protection, XSS escaping, secure file uploads, rate limiting, and security headers.
 */
class Security
{
    /**
     * Send standard HTTP security headers.
     */
    public static function sendHeaders(): void
    {
        if (!headers_sent()) {
            header('X-Frame-Options: SAMEORIGIN');
            header('X-Content-Type-Options: nosniff');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('X-XSS-Protection: 1; mode=block');
        }
    }

    /**
     * Generate or return the current session CSRF token.
     */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Render a hidden CSRF input field for HTML forms.
     */
    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::e(self::csrfToken()) . '">';
    }

    /**
     * Verify submitted CSRF token. Dies with 403 if invalid.
     */
    public static function verifyCsrf(?string $token = null): bool
    {
        $submitted = $token ?? ($_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
        if (empty($_SESSION['csrf_token']) || empty($submitted) || !hash_equals($_SESSION['csrf_token'], $submitted)) {
            http_response_code(403);
            die('Security verification failed (Invalid CSRF token). Please refresh the page and try again.');
        }
        return true;
    }

    /**
     * Escape output for HTML context to prevent XSS.
     */
    public static function e($value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate and securely move an uploaded file.
     *
     * @param array  $file         The $_FILES['field'] array
     * @param string $targetDir    Absolute or relative directory path (inside public/)
     * @param array  $allowedExts  Allowed file extensions e.g. ['jpg','jpeg','png','webp']
     * @param int    $maxBytes     Max file size in bytes (default 5MB)
     * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
     */
    public static function uploadFile(array $file, string $targetDir, array $allowedExts = ['jpg', 'jpeg', 'png', 'webp'], int $maxBytes = 5242880): array
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'path' => null, 'error' => 'File upload error code: ' . ($file['error'] ?? 'unknown')];
        }

        if ($file['size'] > $maxBytes) {
            return ['success' => false, 'path' => null, 'error' => 'File exceeds maximum allowed size (' . round($maxBytes / 1048576, 1) . ' MB).'];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            return ['success' => false, 'path' => null, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedExts)];
        }

        // Verify actual MIME type using finfo
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $mimeMap = [
                'jpg'  => ['image/jpeg', 'image/pjpeg'],
                'jpeg' => ['image/jpeg', 'image/pjpeg'],
                'png'  => ['image/png'],
                'webp' => ['image/webp'],
                'gif'  => ['image/gif'],
                'ico'  => ['image/x-icon', 'image/vnd.microsoft.icon'],
                'svg'  => ['image/svg+xml', 'text/plain'],
                'pdf'  => ['application/pdf'],
                'mp4'  => ['video/mp4'],
                'webm' => ['video/webm'],
            ];

            if (isset($mimeMap[$ext]) && !in_array($mime, $mimeMap[$ext], true)) {
                return ['success' => false, 'path' => null, 'error' => 'File MIME type mismatch (' . $mime . ').'];
            }
        }

        $publicRoot = realpath(__DIR__ . '/../public') ?: (__DIR__ . '/../public');
        $cleanRelDir = trim(str_replace(['..', '\\'], ['', '/'], $targetDir), '/');
        $fullDir = $publicRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRelDir);

        if (!is_dir($fullDir)) {
            mkdir($fullDir, 0755, true);
        }

        $safeName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $destPath = $fullDir . DIRECTORY_SEPARATOR . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['success' => false, 'path' => null, 'error' => 'Failed to move uploaded file.'];
        }

        return ['success' => true, 'path' => $cleanRelDir . '/' . $safeName, 'error' => null];
    }

    /**
     * Session-based rate limiting for sensitive actions (login, OTP, enquiry).
     */
    public static function checkRateLimit(string $key, int $maxAttempts = 5, int $windowSeconds = 300): bool
    {
        $bucket = $_SESSION['rate_limit'][$key] ?? ['count' => 0, 'reset_at' => time() + $windowSeconds];
        if (time() > $bucket['reset_at']) {
            $bucket = ['count' => 0, 'reset_at' => time() + $windowSeconds];
        }
        $bucket['count']++;
        $_SESSION['rate_limit'][$key] = $bucket;

        return $bucket['count'] <= $maxAttempts;
    }

    public static function resetRateLimit(string $key): void
    {
        unset($_SESSION['rate_limit'][$key]);
    }

    /**
     * Flash message helper.
     */
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function getFlash(): ?array
    {
        if (!empty($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}

if (!function_exists('e')) {
    function e($value): string
    {
        return Security::e($value);
    }
}
