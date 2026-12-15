<?php

declare(strict_types=1);

namespace Horses\Core;

use PDO;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection !== null)
            return self::$connection;

        $c = $GLOBALS['horseSettings']['db'];

        foreach (['host', 'name', 'user', 'password'] as $k) {
            if (
                !isset($c[$k]) ||
                !is_string($c[$k]) ||
                $c[$k] === '' ||
                strpos($c[$k], 'CHANGE_ME') !== false
            )
                throw new RuntimeException('Invalid database configuration');
        }

        $port = filter_var(
            $c['port'] ?? 3306,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 65535
                ]
            ]
        );

        if (
            $port === false ||
            preg_match('/[;\x00-\x1f]/', $c['host'] . $c['name'])
        )
            throw new RuntimeException('Invalid database configuration');

        self::$connection = new PDO(
            'mysql:host=' . $c['host'] .
            ';port=' . $port .
            ';dbname=' . $c['name'] .
            ';charset=utf8mb4',
            $c['user'],
            $c['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );

        return self::$connection;
    }
}
