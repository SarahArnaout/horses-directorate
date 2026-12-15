<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function securityIsHttps(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
        return true;
    }

    if ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443) {
        return true;
    }

    if (TRUST_PROXY_HEADERS) {
        $proto = strtolower(trim((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')));
        return $proto === 'https';
    }

    return false;
}

function securityCspNonce(): string
{
    static $nonce = null;

    if ($nonce === null) {
        $nonce = rtrim(strtr(base64_encode(random_bytes(18)), '+/', '-_'), '=');
    }

    return $nonce;
}

function securityApplyHeaders(): void
{
    if (headers_sent()) {
        return;
    }

    $nonce = securityCspNonce();

    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('X-Permitted-Cross-Domain-Policies: none');

    $csp = [
        "default-src 'self'",
        "script-src 'self' 'nonce-{$nonce}'",
        "script-src-attr 'none'",
        "style-src 'self' https://fonts.googleapis.com",
        "font-src 'self' https://fonts.gstatic.com data:",
        "img-src 'self' data: https:",
        "connect-src 'self'",
        "object-src 'none'",
        "base-uri 'self'",
        "frame-ancestors 'none'",
        "form-action 'self'",
        "manifest-src 'self'",
        "worker-src 'self'",
    ];

    header('Content-Security-Policy: ' . implode('; ', $csp));

    if (securityIsHttps()) {
        header('Strict-Transport-Security: max-age=15552000');
    }
}

function securityStartSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    session_name('HORSESSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => securityIsHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();

    $now = time();
    $lastActivity = (int)($_SESSION['_last_activity'] ?? 0);

    if ($lastActivity > 0 && ($now - $lastActivity) > SESSION_IDLE_TIMEOUT) {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    $_SESSION['_last_activity'] = $now;
}

function csrfToken(): string
{
    securityStartSession();

    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8')
        . '">';
}

function csrfIsValid(?string $token): bool
{
    securityStartSession();

    $stored = $_SESSION['_csrf_token'] ?? null;

    return is_string($token)
        && is_string($stored)
        && $token !== ''
        && hash_equals($stored, $token);
}

function securityClientIp(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');

    if (TRUST_PROXY_HEADERS) {
        $forwarded = (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '');
        $first = trim(explode(',', $forwarded)[0] ?? '');
        if ($first !== '' && filter_var($first, FILTER_VALIDATE_IP)) {
            $ip = $first;
        }
    }

    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'unknown';
}

function securityRateLimitPath(string $key): string
{
    return rtrim(SECURITY_STORAGE_PATH, '/\\') . '/' . hash('sha256', $key) . '.json';
}

/**
 * @return array{allowed: bool, retry_after: int, count: int}
 */
function securityRateLimitHit(string $key, int $maxAttempts, int $windowSeconds): array
{
    $now = time();
    $dir = SECURITY_STORAGE_PATH;

    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }

    $path = securityRateLimitPath($key);
    $handle = @fopen($path, 'c+');

    if ($handle !== false && flock($handle, LOCK_EX)) {
        rewind($handle);
        $raw = stream_get_contents($handle);
        $state = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;

        $start = is_array($state) ? (int)($state['start'] ?? $now) : $now;
        $count = is_array($state) ? (int)($state['count'] ?? 0) : 0;

        if (($now - $start) >= $windowSeconds || $start > $now) {
            $start = $now;
            $count = 0;
        }

        $allowed = $count < $maxAttempts;
        if ($allowed) {
            $count++;
        }

        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode(['start' => $start, 'count' => $count], JSON_UNESCAPED_SLASHES));
        fflush($handle);
        flock($handle, LOCK_UN);
        fclose($handle);
        @chmod($path, 0640);

        return [
            'allowed' => $allowed,
            'retry_after' => $allowed ? 0 : max(1, $windowSeconds - ($now - $start)),
            'count' => $count,
        ];
    }

    if (is_resource($handle)) {
        fclose($handle);
    }

    // Safe fallback for restrictive shared-hosting permissions.
    securityStartSession();
    $sessionKey = '_rl_' . hash('sha256', $key);
    $state = $_SESSION[$sessionKey] ?? ['start' => $now, 'count' => 0];
    $start = (int)($state['start'] ?? $now);
    $count = (int)($state['count'] ?? 0);

    if (($now - $start) >= $windowSeconds || $start > $now) {
        $start = $now;
        $count = 0;
    }

    $allowed = $count < $maxAttempts;
    if ($allowed) {
        $count++;
    }

    $_SESSION[$sessionKey] = ['start' => $start, 'count' => $count];

    return [
        'allowed' => $allowed,
        'retry_after' => $allowed ? 0 : max(1, $windowSeconds - ($now - $start)),
        'count' => $count,
    ];
}

function securityRateLimitReset(string $key): void
{
    $path = securityRateLimitPath($key);
    if (is_file($path)) {
        @unlink($path);
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        unset($_SESSION['_rl_' . hash('sha256', $key)]);
    }
}

function securityNormalizeUsername(string $username): string
{
    $username = trim($username);
    $username = preg_replace('/\s+/u', ' ', $username) ?? $username;
    return mb_substr($username, 0, 100, 'UTF-8');
}

function securityBootstrap(): void
{
    if (APP_ENV === 'production' && !APP_DEBUG) {
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');
    }

    securityApplyHeaders();
}
