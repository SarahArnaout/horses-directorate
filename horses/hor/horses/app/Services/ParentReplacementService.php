<?php

declare(strict_types=1);

namespace Horses\Services;

use Horses\Models\HorseRepository;
use PDO;
use RuntimeException;

final class ParentReplacementService
{
    public function __construct(private PDO $db)
    {
    }

    public function prepare(
        int $horse,
        string $type,
        string $number,
        string $reason
    ): array {
        if (
            $horse < 1 ||
            !in_array($type, ['father', 'mother'], true) ||
            $number === '' ||
            strlen($number) > 200 ||
            strlen($reason) > 8000
        )
            throw new RuntimeException('بيانات استبدال العينة غير صحيحة.');

        $repo = new HorseRepository($this->db);

        $graph = $repo->graph(true);

        $row = $graph[$horse] ?? null;

        if (!$row || empty($row['current_sample_id']))
            throw new RuntimeException('الخيل أو العينة الحالية غير موجودة.');

        $lab = new LabResultService($this->db);

        $sample = $lab->lockSample((int) $row['current_sample_id']);

        $lab->assertNoPending((int) $sample['id'], false);

        $allowed = $type === 'father'
            ? ['FATHER_EXCLUDED', 'BOTH_PARENTS_EXCLUDED']
            : ['MOTHER_EXCLUDED', 'BOTH_PARENTS_EXCLUDED'];

        if (!in_array($sample['laboratory_result'], $allowed, true))
            throw new RuntimeException(
                'نتيجة الخيل الحالية لا تسمح باستبدال هذا الطرف.'
            );

        $parentSample = $repo->sample($number);

        if (!$parentSample)
            throw new RuntimeException('رقم العينة الجديد غير موجود.');

        $field = $type . '_horse_id';
        $sampleField = $type . '_sample_number';
        $parent = (int) $parentSample['horse_id'];

        if (
            (int) ($row[$field] ?? 0) === $parent &&
            (string) ($row[$sampleField] ?? '') === $parentSample['sample_number']
        )
            throw new RuntimeException('العينة نفسها مسجلة مسبقاً.');

        PedigreeIntegrity::validate(
            $graph,
            $horse,
            [$field => $parent]
        );

        if (
            $type === 'mother' &&
            (int) ($row[$field] ?? 0) !== $parent
        )
            PedigreeIntegrity::assertMotherInterval(
                $this->db,
                $horse,
                $parent,
                $row['birth_date']
            );

        $old = [
            'sample_id' => (int) $sample['id'],
            'parent_type' => $type,
            'old_parent_horse_id' => (int) ($row[$field] ?? 0),
            'old_sample_number' => $row[$sampleField],
            'lab' => LabResultService::snapshot($sample),
            'parentage' => [
                (int) ($row['father_horse_id'] ?? 0),
                (int) ($row['mother_horse_id'] ?? 0)
            ],
            'birth_date' => $row['birth_date'],
            'gender' => $row['gender']
        ];

        $new = [
            '_workflow' => 'staged_parent_v1',
            'parent_type' => $type,
            'new_parent_horse_id' => $parent,
            'new_sample_number' => $parentSample['sample_number'],
            'reason' => $reason
        ];

        return [$old, $new];
    }

    public function assertNoPending(int $horse): void
    {
        $q = $this->db->prepare(
            "SELECT id FROM approval_requests WHERE horse_id=? AND action_code='REPLACE_PARENT_SAMPLE' AND status='PENDING' LIMIT 1 FOR UPDATE"
        );

        $q->execute([$horse]);

        if ($q->fetchColumn())
            throw new RuntimeException('يوجد طلب استبدال عينة قيد المراجعة.');
    }

    public function audit(
        string $action,
        int $horse,
        int $actor,
        array $old,
        array $new
    ): void {
        $q = $this->db->prepare(
            "INSERT INTO audit_logs(user_id,action,entity_type,entity_id,horse_id,old_values,new_values,ip_address,user_agent) VALUES (?,?,'HORSE',?,?,?,?,?,?)"
        );

        $q->execute([
            $actor,
            $action,
            $horse,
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

    public function apply(
        int $horse,
        int $actor,
        array $old,
        array $new
    ): void {
        [$actual, $candidate] = $this->prepare(
            $horse,
            $new['parent_type'],
            $new['new_sample_number'],
            $new['reason']
        );

        if ($actual !== $old || $candidate !== $new)
            throw new RuntimeException(
                'تغيرت بيانات النسب أو العينة بعد تقديم الطلب. أعد المراجعة.'
            );

        $type = $new['parent_type'];
        $parent = $new['new_parent_horse_id'];
        $number = $new['new_sample_number'];

        $q = $this->db->prepare(
            "INSERT INTO sample_replacements(horse_id,parent_type,old_parent_horse_id,new_parent_horse_id,old_sample_number,new_sample_number,reason,status,created_by) VALUES (?,?,?,?,?,?,?,'PENDING_LAB',?)"
        );

        $q->execute([
            $horse,
            strtoupper($type),
            $old['old_parent_horse_id'] ?: null,
            $parent,
            $old['old_sample_number'],
            $number,
            $new['reason'] ?: null,
            $actor
        ]);

        // Parent reference is a laboratory correction, not a transfer of ownership. Keep owner, stable and historical breeder unchanged.
        $field = $type === 'father'
            ? 'father_horse_id'
            : 'mother_horse_id';

        $sf = $type === 'father'
            ? 'father_sample_number'
            : 'mother_sample_number';

        $rf = $type === 'father'
            ? 'father_reference_type'
            : 'mother_reference_type';

        $q = $this->db->prepare(
            "UPDATE horses SET $field=?, $sf=?, $rf='SAMPLE', updated_by=? WHERE id=?"
        );

        $q->execute([
            $parent,
            $number,
            $actor,
            $horse
        ]);

        // Previous official result and PDF remain in audit snapshot; new laboratory round starts empty.
        $q = $this->db->prepare(
            "UPDATE samples SET direct_laboratory_result='UNDER_TEST',laboratory_result='UNDER_TEST',lab_number=NULL,notes=NULL,lab_result_pdf=NULL,updated_by=? WHERE id=? AND horse_id=?"
        );

        $q->execute([
            $actor,
            $old['sample_id'],
            $horse
        ]);

        require_once dirname(__DIR__, 2) . '/includes/parentage.php';

        \recalculateHorseAndDescendants(
            $this->db,
            $horse,
            $actor
        );
    }
}
