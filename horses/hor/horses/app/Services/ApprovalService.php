<?php

declare(strict_types=1);

namespace Horses\Services;

use PDO;
use RuntimeException;

final class ApprovalService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function decide(
        int $id,
        string $decision,
        string $note,
        int $actor
    ): void {

        if (
            $id <= 0 ||
            !in_array($decision, ['APPROVED', 'REJECTED'], true) ||
            strlen($note) > 8000
        )
            throw new RuntimeException('طلب غير صالح.');

        if ($decision === 'REJECTED' && trim($note) === '')
            throw new RuntimeException('يرجى كتابة سبب الرفض.');

        $this->db->beginTransaction();

        try {

            (new \Horses\Models\HorseRepository($this->db))->graph(true);

            $q = $this->db->prepare(
                'SELECT * FROM approval_requests WHERE id=? FOR UPDATE'
            );

            $q->execute([$id]);

            $row = $q->fetch();

            if (!$row || $row['status'] !== 'PENDING')
                throw new RuntimeException(
                    'الطلب غير موجود أو تمت معالجته سابقاً.'
                );

            if ((int) $row['requested_by'] === $actor)
                throw new RuntimeException(
                    'لا يمكن مراجعة طلبك الشخصي.'
                );

            $old = json_decode((string) $row['old_values'], true);
            $new = json_decode((string) $row['new_values'], true);

            $staged = is_array($new) &&
                $row['action_code'] === 'UPDATE_LAB_RESULT' &&
                $row['entity_type'] === 'SAMPLE' &&
                ($new['_workflow'] ?? null) === 'staged_lab_v1';

            if ($staged && $decision === 'APPROVED') {

                $lab = new LabResultService($this->db);

                $sample = $lab->lockSample((int) $row['entity_id']);

                if (
                    LabResultService::snapshot($sample) !== $old ||
                    (int) $row['horse_id'] !== (int) $sample['horse_id']
                )
                    throw new RuntimeException(
                        'تغيرت بيانات العينة بعد الطلب. ارفض الطلب وأعد تقديمه.'
                    );

                if (
                    !empty($new['lab_result_pdf']) &&
                    !\Horses\Services\DocumentService::resolve(
                        (string) $new['lab_result_pdf']
                    )
                )
                    throw new RuntimeException(
                        'ملف النتيجة غير متاح. تحقق من الوثيقة قبل الموافقة.'
                    );

                $lab->apply($sample, $new, $actor);

                $lab->audit(
                    'APPLY_APPROVED_LAB_RESULT',
                    (int) $sample['id'],
                    (int) $sample['horse_id'],
                    $actor,
                    $old,
                    $new + ['approval_id' => $id]
                );
            }

            if (
                is_array($new) &&
                $row['action_code'] === 'REPLACE_PARENT_SAMPLE' &&
                $row['entity_type'] === 'HORSE' &&
                ($new['_workflow'] ?? null) === 'staged_parent_v1'
            ) {

                $staged = true;

                if ($decision === 'APPROVED') {

                    if (
                        !is_array($old) ||
                        (int) $row['horse_id'] !== (int) $row['entity_id']
                    )
                        throw new RuntimeException(
                            'طلب استبدال غير صحيح.'
                        );

                    $replacement = new ParentReplacementService($this->db);

                    $replacement->apply(
                        (int) $row['horse_id'],
                        $actor,
                        $old,
                        $new
                    );

                    $replacement->audit(
                        'APPLY_APPROVED_PARENT',
                        (int) $row['horse_id'],
                        $actor,
                        $old,
                        $new + ['approval_id' => $id]
                    );
                }
            }

            if (
                is_array($new) &&
                $row['action_code'] === 'TRANSFER_OWNERSHIP' &&
                $row['entity_type'] === 'HORSE_OWNERSHIP' &&
                ($new['_workflow'] ?? null) === 'staged_ownership_v1'
            ) {

                $staged = true;

                if ($decision === 'APPROVED') {

                    if (
                        !is_array($old) ||
                        (int) $row['horse_id'] !== (int) $row['entity_id']
                    )
                        throw new RuntimeException(
                            'طلب ملكية غير صالح.'
                        );

                    $ownership = new OwnershipService($this->db);

                    $historyId = $ownership->apply(
                        (int) $row['horse_id'],
                        $actor,
                        $old,
                        $new
                    );

                    $ownership->audit(
                        'APPLY_APPROVED_OWNERSHIP',
                        $historyId,
                        (int) $row['horse_id'],
                        $actor,
                        $old,
                        $new + ['approval_id' => $id]
                    );
                }
            }

            $q = $this->db->prepare(
                "UPDATE approval_requests SET status=?,admin_note=?,reviewed_by=?,reviewed_at=NOW() WHERE id=? AND status='PENDING'"
            );

            $q->execute([
                $decision,
                $note !== '' ? $note : null,
                $actor,
                $id
            ]);

            $q = $this->db->prepare(
                'INSERT INTO audit_logs(user_id,action,entity_type,entity_id,horse_id,old_values,new_values,ip_address,user_agent) VALUES (?,?,?,?,?,?,?,?,?)'
            );

            $q->execute([
                $actor,
                'REVIEW_APPROVAL',
                'APPROVAL_REQUEST',
                $id,
                $row['horse_id'],

                json_encode(
                    ['status' => 'PENDING'],
                    JSON_THROW_ON_ERROR
                ),

                json_encode(
                    [
                        'status' => $decision,
                        'note' => $note,
                        'action' => $row['action_code'],
                        'staged' => $staged
                    ],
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

            $this->db->commit();

        } catch (\Throwable $e) {

            if ($this->db->inTransaction())
                $this->db->rollBack();

            throw $e;
        }
    }
}
