<?php

declare(strict_types=1);

namespace Horses\Services;

final class DocumentService
{
    private const ACCESS = [
        'owners' => [
            'ADMIN',
            'REGISTRATION_DEPARTMENT'
        ],
        'breeders' => [
            'ADMIN',
            'REGISTRATION_DEPARTMENT'
        ],
        'ownership' => [
            'ADMIN',
            'REGISTRATION_DEPARTMENT'
        ],
        'import_export_parties' => [
            'ADMIN',
            'IMPORT_EXPORT_DEPARTMENT'
        ],
        'lab_results' => [
            'ADMIN',
            'SAMPLES_DEPARTMENT'
        ],
    ];

    public static function parts(string $path): ?array
    {
        if (!preg_match(
            '~\Auploads/([a-z_]+)/([A-Za-z0-9_-]+\.(?:jpe?g|png|webp|pdf))\z~iD',
            $path,
            $m
        ))
            return null;

        return isset(self::ACCESS[$m[1]])
            ? [$m[1], $m[2]]
            : null;
    }

    public static function allowed(string $path, string $role): bool
    {
        $p = self::parts($path);

        return $p !== null &&
            in_array($role, self::ACCESS[$p[0]], true);
    }

    public static function labDirectory(): string
    {
        // Config is already verified outside the document root by bootstrap.
        return dirname((string) $GLOBALS['horseConfigReal']) . '/lab_results';
    }

    public static function resolve(string $path): ?string
    {
        $p = self::parts($path);

        if (!$p)
            return null;

        $dir = $p[0] === 'lab_results'
            ? self::labDirectory()
            : dirname(__DIR__, 2) . '/uploads/' . $p[0];

        if (is_link($dir))
            return null;

        $base = realpath($dir);
        $file = realpath($dir . '/' . $p[1]);

        if (
            !$base ||
            !$file ||
            dirname($file) !== $base ||
            is_link($dir . '/' . $p[1]) ||
            !is_file($file) ||
            !is_readable($file)
        )
            return null;

        return $file;
    }

    public static function validImage(array $file, string $extension): bool
    {
        $tmp = $file['tmp_name'] ?? null;

        if (!is_string($tmp) || !is_uploaded_file($tmp))
            return false;

        $map = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ];

        $image = @getimagesize($tmp);

        return isset($map[$extension]) &&
            $image !== false &&
            ($image['mime'] ?? null) === $map[$extension] &&
            (new \finfo(FILEINFO_MIME_TYPE))->file($tmp) === $map[$extension];
    }
}
