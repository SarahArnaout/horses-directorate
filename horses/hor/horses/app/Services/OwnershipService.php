<?php

declare(strict_types=1);

namespace Horses\Services;

use PDO;
use RuntimeException;

final class OwnershipService
{
    public function __construct(private PDO $db)
    {
    }

    public function snapshot(int $horse): array
    {
        $q = $this->db->prepare(
            'SELECT id,current_owner_id,stable_id,governorate_id,birth_date,current_sample_id,tattoo_number FROM horses WHERE id=? FOR UPDATE'
        );

        $q->execute([$horse]);

        $h = $q->fetch(PDO::FETCH_ASSOC);

        if (!$h)
            throw new RuntimeException('الخيل غير موجود.');

        $q = $this->db->prepare(
            'SELECT id,owner_id,ownership_date,ownership_end_date FROM horse_ownership_history WHERE horse_id=? ORDER BY ownership_date,id FOR UPDATE'
        );

        $q->execute([$horse]);

        $history = $q->fetchAll(PDO::FETCH_ASSOC);

        $open = array_values(
            array_filter(
                $history,
                static fn($x) => $x['ownership_end_date'] === null
            )
        );

        if (
            count($open) > 1 ||
            (
                $open &&
                (int) $open[0]['owner_id'] !== (int) $h['current_owner_id']
            )
        )
            throw new RuntimeException(
                'سجل الملكية التاريخي متعارض؛ يجب تدقيقه قبل النقل.'
            );

        $latest = $history ? end($history) : null;

        if (
            $open &&
            $latest &&
            (int) $open[0]['id'] !== (int) $latest['id']
        )
            throw new RuntimeException(
                'سجل الملكية المفتوح ليس أحدث سجل؛ يجب تدقيقه قبل النقل.'
            );

        $sample = null;

        if ($h['current_sample_id']) {
            $q = $this->db->prepare(
                'SELECT sample_number FROM samples WHERE id=? AND horse_id=? FOR UPDATE'
            );

            $q->execute([
                $h['current_sample_id'],
                $horse
            ]);

            $sample = $q->fetchColumn();

            if ($sample === false)
                throw new RuntimeException('عينة الخيل غير متطابقة.');
        }

        return [
            'owner_id' => (int) $h['current_owner_id'],
            'stable_id' => (int) $h['stable_id'],
            'governorate_id' => (int) $h['governorate_id'],
            'birth_date' => $h['birth_date'],
            'sample_id' => (int) $h['current_sample_id'],
            'sample_number' => $sample,
            'tattoo_number' => $h['tattoo_number'],
            'latest_id' => (int) ($latest['id'] ?? 0),
            'latest_date' => $latest['ownership_date'] ?? null,
            'latest_end' => $latest['ownership_end_date'] ?? null,
            'open_id' => (int) ($open[0]['id'] ?? 0)
        ];
    }

    public function validate(array $old, array $new): void
    {
        if (
            (int) $new['owner_id'] < 1 ||
            (int) $new['owner_id'] === $old['owner_id']
        )
            throw new RuntimeException('اختر مالكاً جديداً مختلفاً.');

        OperationalRules::transferDate(
            $new['ownership_date'],
            $old['birth_date'],
            $old['latest_date'],
            date('Y-m-d')
        );

        if (
            $old['latest_end'] &&
            $new['ownership_date'] <= $old['latest_end']
        )
            throw new RuntimeException(
                'التاريخ يتداخل مع فترة ملكية سابقة.'
            );

        $q = $this->db->prepare(
            'SELECT id FROM owners WHERE id=? FOR UPDATE'
        );

        $q->execute([$new['owner_id']]);

        if (!$q->fetchColumn())
            throw new RuntimeException('المالك غير موجود.');

        $q = $this->db->prepare(
            'SELECT id FROM owner_stables WHERE id=? AND owner_id=? FOR UPDATE'
        );

        $q->execute([
            $new['stable_id'],
            $new['owner_id']
        ]);

        if (!$q->fetchColumn())
            throw new RuntimeException('الإسطبل لا يتبع المالك الجديد.');

        $q = $this->db->prepare(
            'SELECT id FROM governorates WHERE id=?'
        );

        $q->execute([$new['governorate_id']]);

        if (!$q->fetchColumn())
            throw new RuntimeException('المحافظة غير موجودة.');

        if (!DocumentService::resolve($new['procedure_image']))
            throw new RuntimeException('وثيقة نقل الملكية غير متاحة.');
    }

    public function assertNoPending(int $horse): void
    {
        $q = $this->db->prepare(
            "SELECT id FROM approval_requests WHERE horse_id=? AND action_code='TRANSFER_OWNERSHIP' AND status='PENDING' LIMIT 1 FOR UPDATE"
        );

        $q->execute([$horse]);

        if ($q->fetchColumn())
            throw new RuntimeException('يوجد طلب نقل ملكية قيد المراجعة.');
    }

    public function apply(
        int $horse,
        int $actor,
        array $old,
        array $new
    ): int {
        if ($this->snapshot($horse) !== $old)
            throw new RuntimeException(
                'تغير سجل الملكية أو الخيل بعد تقديم الطلب. أعد تقديم الطلب.'
            );

        $this->validate($old, $new);

        if ($old['open_id']) {
            $q = $this->db->prepare(
                'UPDATE horse_ownership_history SET ownership_end_date=DATE_SUB(?,INTERVAL 1 DAY) WHERE id=? AND ownership_end_date IS NULL'
            );

            $q->execute([
                $new['ownership_date'],
                $old['open_id']
            ]);

            if ($q->rowCount() !== 1)
                throw new RuntimeException('تغير سجل الملكية السابق.');
        }

        $q = $this->db->prepare(
            'INSERT INTO horse_ownership_history(horse_id,owner_id,sample_number_snapshot,tattoo_number_snapshot,ownership_date,procedure_image,new_governorate_id,notes,created_by) VALUES(?,?,?,?,?,?,?,?,?)'
        );

        $q->execute([
            $horse,
            $new['owner_id'],
            $old['sample_number'],
            $old['tattoo_number'],
            $new['ownership_date'],
            $new['procedure_image'],
            $new['governorate_id'],
            $new['notes'] ?: null,
            $actor
        ]);

        $id = (int) $this->db->lastInsertId();

        $q = $this->db->prepare(
            'UPDATE horses SET current_owner_id=?,stable_id=?,governorate_id=?,updated_by=? WHERE id=?'
        );

        $q->execute([
            $new['owner_id'],
            $new['stable_id'],
            $new['governorate_id'],
            $actor,
            $horse
        ]);

        return $id;
    }

    public function audit(
        string $action,
        int $entity,
        int $horse,
        int $actor,
        array $old,
        array $new
    ): void {
        $q = $this->db->prepare(
            "INSERT INTO audit_logs(user_id,action,entity_type,entity_id,horse_id,old_values,new_values,ip_address,user_agent) VALUES(?,?,'HORSE_OWNERSHIP',?,?,?,?,?,?)"
        );

        $q->execute([
            $actor,
            $action,
            $entity,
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
