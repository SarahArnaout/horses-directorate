<?php
declare(strict_types=1);

return [
    'APP_URL' => 'https://sy-horses.orca-apps.digital',
    'BASE_URL' => '',
    'APP_ENV' => 'production',
    'APP_DEBUG' => false,

    'DB_HOST' => 'localhost',
    'DB_PORT' => 3306,
    'DB_NAME' => 'x-x-x-x-x',
    'DB_USER' => 'x-x-x-x-x',
    'DB_PASS' => 'x-x-x-x-x',

    // Keep public self-registration disabled unless explicitly required.
    'PUBLIC_REGISTRATION_ENABLED' => false,
    'PUBLIC_REGISTRATION_ROLE_ID' => 0,

    'LOGIN_MAX_ATTEMPTS' => 5,
    'LOGIN_WINDOW_SECONDS' => 900,
    'SESSION_IDLE_TIMEOUT' => 1800,

    // Keep rate-limit state outside the web root as well.
    'SECURITY_STORAGE_PATH' => __DIR__ . '/storage/security',

    // Current public catalogue visibility policy.
    'PUBLIC_HORSE_TATTOO_MIN' => 1001,
    'PUBLIC_HORSE_TATTOO_MAX' => 1012,
];
