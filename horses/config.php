<?php
declare(strict_types=1);

/**
 * Central application configuration.
 *
 * Production secrets should come from environment variables or from a config
 * file OUTSIDE the public web root. By default this project reads
 * ../../config.local.php when the site lives in public_html/horses and the
 * subdomain document root points to that folder. HORSES_CONFIG_FILE may
 * override that location when the hosting environment supports custom variables.
 */

if (!function_exists('appConfigValue')) {
    function appConfigValue(string $key, mixed $default = null): mixed
    {
        static $local = null;

        if ($local === null) {
            $local = [];

            $externalPath = getenv('HORSES_CONFIG_FILE');

            $candidates = [];
            if (is_string($externalPath) && $externalPath !== '') {
                $candidates[] = $externalPath;
            } else {
                // Preferred production layout:
                // /home/ACCOUNT/config.local.php
                // /home/ACCOUNT/public_html/horses/config.php
                $candidates[] = dirname(__DIR__, 2) . '/config.local.php';

                // Backward-compatible fallback if the site is ever moved
                // directly under public_html.
                $candidates[] = dirname(__DIR__) . '/config.local.php';
            }

            foreach ($candidates as $candidate) {
                if (!is_file($candidate)) {
                    continue;
                }

                $loaded = require $candidate;
                if (is_array($loaded)) {
                    $local = $loaded;
                    break;
                }
            }
        }

        $environmentValue = getenv($key);
        if ($environmentValue !== false && $environmentValue !== '') {
            return $environmentValue;
        }

        return array_key_exists($key, $local)
            ? $local[$key]
            : $default;
    }
}

if (!function_exists('appConfigBool')) {
    function appConfigBool(string $key, bool $default = false): bool
    {
        $value = appConfigValue($key, $default ? '1' : '0');

        if (is_bool($value)) {
            return $value;
        }

        return filter_var((string)$value, FILTER_VALIDATE_BOOLEAN);
    }
}

// Keep the existing project path as a default so current redirects continue to work.
define('BASE_URL', rtrim((string)appConfigValue('BASE_URL', ''), '/'));
define('APP_URL', rtrim((string)appConfigValue('APP_URL', 'https://sy-horses.orca-apps.digital'), '/'));
define('APP_ENV', (string)appConfigValue('APP_ENV', 'production'));
define('APP_DEBUG', appConfigBool('APP_DEBUG', false));
define('TRUST_PROXY_HEADERS', appConfigBool('TRUST_PROXY_HEADERS', false));

// Database secrets are intentionally not stored under public_html.
define('DB_HOST', (string)appConfigValue('DB_HOST', 'localhost'));
define('DB_PORT', (int)appConfigValue('DB_PORT', 3306));
define('DB_NAME', (string)appConfigValue('DB_NAME', ''));
define('DB_USER', (string)appConfigValue('DB_USER', ''));
define('DB_PASS', (string)appConfigValue('DB_PASS', ''));
define('DB_CHARSET', 'utf8mb4');

// Public self-registration is disabled by default. If enabled, the role is
// chosen only by server configuration; user-submitted role_id is ignored.
define('PUBLIC_REGISTRATION_ENABLED', appConfigBool('PUBLIC_REGISTRATION_ENABLED', false));
define('PUBLIC_REGISTRATION_ROLE_ID', (int)appConfigValue('PUBLIC_REGISTRATION_ROLE_ID', 0));

define('LOGIN_MAX_ATTEMPTS', max(3, (int)appConfigValue('LOGIN_MAX_ATTEMPTS', 5)));
define('LOGIN_WINDOW_SECONDS', max(60, (int)appConfigValue('LOGIN_WINDOW_SECONDS', 900)));
define('SESSION_IDLE_TIMEOUT', max(300, (int)appConfigValue('SESSION_IDLE_TIMEOUT', 1800)));

define('DASHBOARD_URL', (string)appConfigValue('DASHBOARD_URL', BASE_URL . '/dashboard.php'));
define('SECURITY_STORAGE_PATH', (string)appConfigValue('SECURITY_STORAGE_PATH', dirname(__DIR__, 2) . '/storage/security'));

// Current public catalogue visibility rule, centralized so every public endpoint
// applies the same range instead of leaking records through related views.
define('PUBLIC_HORSE_TATTOO_MIN', (int)appConfigValue('PUBLIC_HORSE_TATTOO_MIN', 1001));
define('PUBLIC_HORSE_TATTOO_MAX', (int)appConfigValue('PUBLIC_HORSE_TATTOO_MAX', 1012));
