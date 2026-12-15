<?php

declare(strict_types=1);

// Resolve the private directory relative to the actual document root, not app nesting.
// HORSES_CONFIG_FILE may explicitly select another absolute, non-public config file.

$horseAppRoot = realpath(__DIR__);

$horseDocRootInput = $_SERVER['DOCUMENT_ROOT'] ?? '';

$horseDocRoot = is_string($horseDocRootInput) && $horseDocRootInput !== ''
    ? realpath($horseDocRootInput)
    : false;

if (
    (!$horseDocRoot || !is_dir($horseDocRoot)) &&
    PHP_SAPI === 'cli'
) {

    $horseAncestor = $horseAppRoot;

    while (
        $horseAncestor &&
        dirname($horseAncestor) !== $horseAncestor
    ) {

        if (basename($horseAncestor) === 'public_html') {
            $horseDocRoot = $horseAncestor;
            break;
        }

        $horseAncestor = dirname($horseAncestor);
    }
}

if (
    !$horseDocRoot ||
    !is_dir($horseDocRoot) ||
    !$horseAppRoot
) {
    http_response_code(503);

    exit('إعدادات النظام الخاصة غير متاحة.');
}

$horseDocRoot = rtrim($horseDocRoot, DIRECTORY_SEPARATOR);

$horseConfigPath = getenv('HORSES_CONFIG_FILE')
    ?: dirname($horseDocRoot) . '/horses-private/config.php';

$horseConfigReal = realpath($horseConfigPath);

if (
    !$horseConfigReal ||
    !is_file($horseConfigReal) ||
    !is_readable($horseConfigReal) ||
    $horseConfigReal === $horseDocRoot ||
    strpos(
        $horseConfigReal,
        $horseDocRoot . DIRECTORY_SEPARATOR
    ) === 0 ||
    $horseConfigReal === $horseAppRoot ||
    strpos(
        $horseConfigReal,
        $horseAppRoot . DIRECTORY_SEPARATOR
    ) === 0
) {
    http_response_code(503);

    exit('إعدادات النظام الخاصة غير متاحة.');
}

$horseSettings = require $horseConfigReal;

if (
    !is_array($horseSettings) ||
    !isset($horseSettings['db']) ||
    !is_array($horseSettings['db'])
) {
    http_response_code(503);

    exit('إعدادات النظام غير صالحة.');
}

// Auto-detect the installation path when the private config leaves base_url unset.

$horseDetectedBase = null;

if ($horseAppRoot === $horseDocRoot)
    $horseDetectedBase = '';

elseif (
    strpos(
        $horseAppRoot,
        $horseDocRoot . DIRECTORY_SEPARATOR
    ) === 0
) {
    $horseDetectedBase = str_replace(
        DIRECTORY_SEPARATOR,
        '/',
        substr($horseAppRoot, strlen($horseDocRoot))
    );
}

$horseBase = $horseSettings['base_url'] ?? $horseDetectedBase;

if (
    !is_string($horseBase) ||
    !preg_match('~^(?:/[A-Za-z0-9_-]+)*$~D', $horseBase)
) {
    http_response_code(503);

    exit('إعدادات المسار غير صالحة.');
}

if (!defined('BASE_URL'))
    define('BASE_URL', $horseBase);
