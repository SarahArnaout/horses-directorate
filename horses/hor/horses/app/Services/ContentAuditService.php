<?php

declare(strict_types=1);

namespace Horses\Services;

use PDO;
use RuntimeException;

final class ContentAuditService
{
    private const TABLES = [
        'articles' => 'ARTICLE',
        'services' => 'SERVICE',
        'faqs' => 'FAQ',
        'directorate_locations' => 'LOCATION'
    ];

    public function __construct(private PDO $db)
    {
    }

    public function snapshot(string $table, int $id): ?array
    {
        if (!isset(self::TABLES[$table]))
            throw new RuntimeException('نوع المحتوى غير صالح.');

        if ($id === 0)
            return null;

        if ($id < 0)
            throw new RuntimeException('السجل غير صالح.');

        $q = $this->db->prepare(
            "SELECT * FROM $table WHERE id=? FOR UPDATE"
        );

        $q->execute([$id]);

        $row = $q->fetch(PDO::FETCH_ASSOC);

        if (!$row)
            throw new RuntimeException('السجل غير موجود.');

        return $row;
    }

    public function record(
        string $table,
        int $id,
        int $actor,
        ?array $old,
        ?array $new
    ): void {
        if (
            !isset(self::TABLES[$table]) ||
            $id < 1 ||
            ($old === null && $new === null)
        )
            throw new RuntimeException('عملية محتوى غير صالحة.');

        $action = $old === null
            ? 'SITE_CONTENT_CREATE'
            : ($new === null
                ? 'SITE_CONTENT_DELETE'
                : 'SITE_CONTENT_UPDATE');

        $q = $this->db->prepare(
            'INSERT INTO audit_logs(user_id,action,entity_type,entity_id,old_values,new_values,ip_address,user_agent) VALUES(?,?,?,?,?,?,?,?)'
        );

        $q->execute([
            $actor,
            $action,
            self::TABLES[$table],
            $id,
            $old === null
                ? null
                : json_encode(
                    $old,
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                ),
            $new === null
                ? null
                : json_encode(
                    $new,
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                ),
            substr(
                (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
                0,
                45
            ) ?: null,
            substr(
                (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''),
                0,
                500
            ) ?: null
        ]);
    }
}
