<?php

declare(strict_types=1);

require (dirname(__DIR__, 3) . '/registration') . '/../includes/auth_check.php';

requireRole(['ADMIN', 'REGISTRATION_DEPARTMENT']);

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);

    header('Allow: GET');

    exit('أعد فتح نموذج نقل الملكية الجديد.');
}

header(
    'Location: ' . BASE_URL . '/registration/ownership_transfer.php',
    true,
    303
);

exit;
