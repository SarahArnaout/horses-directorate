<?php

declare(strict_types=1);

namespace Horses\Services;

use PDO;
use RuntimeException;

final class LabResultService
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public const RESULTS = [
        'UNDER_TEST',
        'BOTH_PARENTS_MATCH',
        'MOTHER_EXCLUDED',
        'FATHER_EXCLUDED',
        'BOTH_PARENTS_EXCLUDED'
    ];

    public static function snapshot(array $row): array
    {
        return [
            'horse_id' => (int) $row['horse_id'],
            'lab_number' => $row['lab_number'],
            'direct_laboratory_result' => $row['direct_laboratory_result'],
            'laboratory_result' => $row['laboratory_result'],
            'notes' => $row['notes'],
            'lab_result_pdf' => $row['lab_result_pdf']
        ];
    }

    public function lockSample(int $id): array
    {
        (new \Horses\Models\HorseRepository($this->db))->graph(true);

        $q = $this->db->prepare(
            'SELECT * FROM samples WHERE id=? FOR UPDATE'
        );

        $q->execute([$id]);

        $row = $q->fetch();

        if (!$row)
            throw new RuntimeException('العينة غير موجودة.');

        $h = $this->db->prepare(
            'SELECT current_sample_id FROM horses WHERE id=? FOR UPDATE'
        );

        $h->execute([$row['horse_id']]);

        if ((int) $h->fetchColumn() !== $id)
            throw new RuntimeException('هذه ليست العينة الحالية للخيل.');

        $a = $this->db->prepare(
            "SELECT status FROM approval_requests WHERE action_code='COMPLETE_SAMPLE_REGISTRATION' AND entity_type='HORSE' AND entity_id=? ORDER BY id DESC LIMIT 1"
        );

        $a->execute([$row['horse_id']]);

        $status = $a->fetchColumn();

        if ($status !== false && $status !== 'APPROVED')
            throw new RuntimeException('تسجيل العينة غير معتمد.');

        return $row;
    }

    public function assertNoPending(
        int $id,
        bool $checkParent = true
    ): void {
        $q = $this->db->prepare(
            "SELECT id FROM approval_requests WHERE action_code='UPDATE_LAB_RESULT' AND entity_type='SAMPLE' AND entity_id=? AND status='PENDING' LIMIT 1 FOR UPDATE"
        );

        $q->execute([$id]);

        if ($q->fetchColumn())
            throw new RuntimeException('يوجد طلب نتيجة قيد المراجعة لهذه العينة.');

        if ($checkParent) {
            $q = $this->db->prepare(
                "SELECT ar.id FROM approval_requests ar JOIN samples s ON s.horse_id=ar.horse_id WHERE s.id=? AND ar.action_code='REPLACE_PARENT_SAMPLE' AND ar.status='PENDING' LIMIT 1 FOR UPDATE"
            );

            $q->execute([$id]);

            if ($q->fetchColumn())
                throw new RuntimeException('يوجد طلب استبدال نسب قيد المراجعة.');
        }
    }

    public function apply(
        array $old,
        array $new,
        int $actor
    ): void {
        if (!in_array(
            $new['laboratory_result'] ?? null,
            self::RESULTS,
            true
        ))
            throw new RuntimeException('نتيجة غير صحيحة.');

        $q = $this->db->prepare(
            'UPDATE samples SET lab_number=?,direct_laboratory_result=?,notes=?,lab_result_pdf=?,updated_by=? WHERE id=?'
        );

        $q->execute([
            $new['lab_number'],
            $new['laboratory_result'],
            $new['notes'],
            $new['lab_result_pdf'],
            $actor,
            $old['id']
        ]);

        require_once dirname(__DIR__, 2) . '/includes/parentage.php';

        \recalculateHorseAndDescendants(
            $this->db,
            (int) $old['horse_id'],
            $actor
        );
    }

    public function audit(
        string $action,
        int $sample,
        int $horse,
        int $actor,
        array $old,
        array $new
    ): void {
        $q = $this->db->prepare(
            "INSERT INTO audit_logs(user_id,action,entity_type,entity_id,horse_id,old_values,new_values,ip_address,user_agent) VALUES (?,?,'SAMPLE',?,?,?,?,?,?)"
        );

        $q->execute([
            $actor,
            $action,
            $sample,
            $horse,
            json_encode(
                $old,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            ),
            json_encode(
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
