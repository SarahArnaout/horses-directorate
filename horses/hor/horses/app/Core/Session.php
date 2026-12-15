<?php

declare(strict_types=1);

namespace Horses\Core;

final class Session
{
    public const IDLE = 1800;
    public const ABSOLUTE = 28800;

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE)
            return;

        $secure = ($GLOBALS['horseSettings']['secure_cookie'] ?? true) !== false;

        // HTTPS required by default. Do not trust client-supplied forwarded headers.
        if (
            $secure &&
            PHP_SAPI !== 'cli' &&
            (
                empty($_SERVER['HTTPS']) ||
                strtolower((string) $_SERVER['HTTPS']) === 'off'
            )
        ) {
            http_response_code(403);

            exit('يتطلب النظام اتصال HTTPS آمناً.');
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', '0');
        ini_set('session.gc_maxlifetime', (string) self::ABSOLUTE);

        session_name('HORSESMVCSESSID');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => BASE_URL === '' ? '/' : BASE_URL . '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        if (!session_start())
            throw new \RuntimeException('Session unavailable');

        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: same-origin');
    }

    public static function token(): string
    {
        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token']) ||
            strlen($_SESSION['csrf_token']) !== 64
        )
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return $_SESSION['csrf_token'];
    }

    public static function validToken($value): bool
    {
        return is_string($value) &&
            isset($_SESSION['csrf_token']) &&
            is_string($_SESSION['csrf_token']) &&
            strlen($_SESSION['csrf_token']) === 64 &&
            hash_equals($_SESSION['csrf_token'], $value);
    }

    public static function establish(array $user): void
    {
        if (!session_regenerate_id(true))
            throw new \RuntimeException('Session rotation failed');

        $_SESSION = [
            'user' => [
                'id' => (int) $user['id'],
                'full_name' => $user['full_name'],
                'username' => $user['username'],
                'role_id' => (int) $user['role_id'],
                'role_code' => $user['role_code'],
                'role_name' => $user['role_name']
            ],
            'auth_started' => time(),
            'auth_seen' => time(),
            'auth_stamp' => self::stamp($user)
        ];

        self::token();
    }

    public static function stamp(array $user): string
    {
        return hash(
            'sha256',
            $user['password_hash'] . ':' . (int) ($user['auth_version'] ?? 0)
        );
    }

    public static function expired(int $now): bool
    {
        $start = $_SESSION['auth_started'] ?? 0;
        $seen = $_SESSION['auth_seen'] ?? 0;

        return !is_int($start) ||
            !is_int($seen) ||
            $start <= 0 ||
            $seen < $start ||
            $seen > $now ||
            $now - $seen >= self::IDLE ||
            $now - $start >= self::ABSOLUTE;
    }

    public static function destroy(): void
    {
        $_SESSION = [];

        $p = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 3600,
                'path' => $p['path'],
                'domain' => $p['domain'],
                'secure' => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => 'Lax'
            ]
        );

        if (session_status() === PHP_SESSION_ACTIVE)
            session_destroy();
    }
}
