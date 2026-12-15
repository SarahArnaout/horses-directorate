<?php

declare(strict_types=1);

namespace Horses\Controllers;

use Horses\Services\DocumentService;

final class DocumentController
{
    public function serve(array $user): void
    {
        if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
            http_response_code(405);

            return;
        }

        $path = $_GET['path'] ?? null;

        if (!is_string($path) || !DocumentService::allowed($path, $user['role_code'])) {
            http_response_code(404);

            return;
        }

        $file = DocumentService::resolve($path);

        if (!$file) {
            http_response_code(404);

            return;
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file);

        if (!in_array(
            $mime,
            ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'],
            true
        )) {
            http_response_code(404);

            return;
        }

        header('Content-Type: ' . $mime);

        header('Content-Length: ' . filesize($file));

        header(
            'Content-Disposition: ' .
            ($mime === 'application/pdf' ? 'attachment' : 'inline') .
            '; filename="' . basename($file) . '"'
        );

        header('Cache-Control: no-store, private');

        header('X-Content-Type-Options: nosniff');

        header("Content-Security-Policy: default-src 'none'; sandbox");

        if (session_status() === PHP_SESSION_ACTIVE)
            session_write_close();

        if ($_SERVER['REQUEST_METHOD'] !== 'HEAD')
            readfile($file);
    }
}
