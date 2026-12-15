<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

$activePage = 'website-dashboard';

$totalArticles =
    (int)$pdo->query("
        SELECT COUNT(*)
        FROM articles
    ")->fetchColumn();

$publishedArticles =
    (int)$pdo->query("
        SELECT COUNT(*)
        FROM articles
        WHERE status = 'PUBLISHED'
    ")->fetchColumn();

$totalServices =
    (int)$pdo->query("
        SELECT COUNT(*)
        FROM services
    ")->fetchColumn();

$publishedServices =
    (int)$pdo->query("
        SELECT COUNT(*)
        FROM services
        WHERE status = 'PUBLISHED'
    ")->fetchColumn();

$totalLocations =
    (int)$pdo->query("
        SELECT COUNT(*)
        FROM directorate_locations
    ")->fetchColumn();

$publishedLocations =
    (int)$pdo->query("
        SELECT COUNT(*)
        FROM directorate_locations
        WHERE status = 'PUBLISHED'
    ")->fetchColumn();
require dirname(__DIR__,2) . '/Views/site_admin/index.php';
