<?php

declare(strict_types=1);


/* =========================================================
   CONSTANTS
========================================================= */

const LAB_UNDER_TEST = 'UNDER_TEST';

const LAB_MATCH = 'BOTH_PARENTS_MATCH';

const LAB_MOTHER_EXCLUDED = 'MOTHER_EXCLUDED';

const LAB_FATHER_EXCLUDED = 'FATHER_EXCLUDED';

const LAB_BOTH_EXCLUDED = 'BOTH_PARENTS_EXCLUDED';


/* =========================================================
   هل نتيجة الخيل فيها أي استبعاد؟
========================================================= */

function isExcludedResult(?string $result): bool
{
    return in_array(
        $result,
        [
            LAB_MOTHER_EXCLUDED,
            LAB_FATHER_EXCLUDED,
            LAB_BOTH_EXCLUDED
        ],
        true
    );
}


/* =========================================================
   جلب النتيجة النهائية لخيل
========================================================= */

function getHorseEffectiveResult(
    PDO $pdo,
    int $horseId
): ?string {

    $stmt = $pdo->prepare("
        SELECT
            s.laboratory_result

        FROM horses h

        LEFT JOIN samples s
            ON s.id = h.current_sample_id

        WHERE h.id = ?

        LIMIT 1
    ");

    $stmt->execute([
        $horseId
    ]);


    $result = $stmt->fetchColumn();


    return $result !== false
        ? (string)$result
        : null;
}


/* =========================================================
   هل الخيل نفسه غير صالح كنسب؟
========================================================= */

function horseIsParentageInvalid(
    PDO $pdo,
    int $horseId
): bool {

    $result =
        getHorseEffectiveResult(
            $pdo,
            $horseId
        );


    return isExcludedResult(
        $result
    );
}


/* =========================================================
   حساب النتيجة النهائية لخيل

   direct_laboratory_result:
   نتيجة المختبر الأصلية

   laboratory_result:
   النتيجة النهائية التي يعتمدها النظام
========================================================= */

function calculateEffectiveLabResult(
    PDO $pdo,
    int $horseId
): string {

    $stmt = $pdo->prepare("
        SELECT

            h.id,

            h.father_horse_id,

            h.mother_horse_id,

            s.direct_laboratory_result

        FROM horses h

        LEFT JOIN samples s
            ON s.id = h.current_sample_id

        WHERE h.id = ?

        LIMIT 1
    ");

    $stmt->execute([
        $horseId
    ]);


    $horse = $stmt->fetch();


    if (!$horse) {

        throw new RuntimeException(
            'الخيل غير موجود.'
        );
    }


    /*
     * إذا لم توجد عينة حالية
     */

    if (
        $horse['direct_laboratory_result']
        === null
    ) {

        return LAB_UNDER_TEST;
    }


    $directResult =
        (string)$horse[
            'direct_laboratory_result'
        ];


    /*
     * إذا المختبر لم يعط نتيجة بعد
     */

    if (
        $directResult
        === LAB_UNDER_TEST
    ) {

        return LAB_UNDER_TEST;
    }


    /*
     * المشاكل المباشرة لهذا الخيل
     */

    $fatherExcluded = false;

    $motherExcluded = false;


    if (
        in_array(
            $directResult,
            [
                LAB_FATHER_EXCLUDED,
                LAB_BOTH_EXCLUDED
            ],
            true
        )
    ) {

        $fatherExcluded = true;
    }


    if (
        in_array(
            $directResult,
            [
                LAB_MOTHER_EXCLUDED,
                LAB_BOTH_EXCLUDED
            ],
            true
        )
    ) {

        $motherExcluded = true;
    }


    /* =====================================================
       المشكلة الموروثة من الأب

       حتى لو المختبر قال MATCH،
       إذا الأب نفسه مستبعد:
       الابن يصبح FATHER_EXCLUDED
    ===================================================== */

    if (
        !empty(
            $horse['father_horse_id']
        )
    ) {

        $fatherInvalid =
            horseIsParentageInvalid(
                $pdo,
                (int)$horse[
                    'father_horse_id'
                ]
            );


        if ($fatherInvalid) {

            $fatherExcluded = true;
        }
    }


    /* =====================================================
       المشكلة الموروثة من الأم
    ===================================================== */

    if (
        !empty(
            $horse['mother_horse_id']
        )
    ) {

        $motherInvalid =
            horseIsParentageInvalid(
                $pdo,
                (int)$horse[
                    'mother_horse_id'
                ]
            );


        if ($motherInvalid) {

            $motherExcluded = true;
        }
    }


    /* =====================================================
       النتيجة النهائية
    ===================================================== */

    if (
        $fatherExcluded
        && $motherExcluded
    ) {

        return LAB_BOTH_EXCLUDED;
    }


    if ($fatherExcluded) {

        return LAB_FATHER_EXCLUDED;
    }


    if ($motherExcluded) {

        return LAB_MOTHER_EXCLUDED;
    }


    /*
     * لا توجد مشكلة موروثة
     */

    return $directResult;
}


/* =========================================================
   تحديث خيل واحد
========================================================= */

function recalculateHorseResult(
    PDO $pdo,
    int $horseId,
    ?int $userId = null
): string {

    $effectiveResult =
        calculateEffectiveLabResult(
            $pdo,
            $horseId
        );


    /*
     * لا نقارن ENUM مع نصوص ذات Collation مختلف
     * داخل CASE بشكل غير ضروري.
     *
     * نحدد حالة الوشم هنا في PHP.
     */

    $horseStmt =
        $pdo->prepare("
            SELECT tattoo_status

            FROM horses

            WHERE id = ?

            LIMIT 1
        ");


    $horseStmt->execute([
        $horseId
    ]);


    $currentTattooStatus =
        $horseStmt->fetchColumn();


    /*
     * إذا تم الوشم فعلياً سابقاً
     * لا نرجعه للخلف تلقائياً.
     */

    if (
        $currentTattooStatus
        === 'TATTOOED'
    ) {

        $newTattooStatus =
            'TATTOOED';

    } elseif (
        $effectiveResult
        === LAB_MATCH
    ) {

        $newTattooStatus =
            'PENDING_TATTOO';

    } else {

        $newTattooStatus =
            'NOT_TATTOOED';
    }


    /*
     * تحديث النتيجة النهائية
     */

    $sampleStmt =
        $pdo->prepare("
            UPDATE samples s

            INNER JOIN horses h
                ON h.current_sample_id = s.id

            SET

                s.laboratory_result = ?,

                s.updated_by = ?

            WHERE h.id = ?
        ");


    $sampleStmt->execute([
        $effectiveResult,
        $userId,
        $horseId
    ]);


    /*
     * تحديث الخيل بشكل منفصل
     */

    $horseUpdate =
        $pdo->prepare("
            UPDATE horses

            SET

                tattoo_status = ?,

                updated_by = ?

            WHERE id = ?
        ");


    $horseUpdate->execute([
        $newTattooStatus,
        $userId,
        $horseId
    ]);


    return $effectiveResult;
}


/* =========================================================
   جلب أبناء خيل
========================================================= */

function getHorseChildren(
    PDO $pdo,
    int $horseId
): array {

    $stmt =
        $pdo->prepare("
            SELECT id
            FROM horses
            WHERE
                father_horse_id = ?
                OR
                mother_horse_id = ?
            ORDER BY id
        ");
    $stmt->execute([
        $horseId,
        $horseId
    ]);
    return $stmt->fetchAll();
}
/* =========================================================
   إعادة حساب الخيل وكل ذريته

   الأب
    ↓
   الابن
    ↓
   الحفيد
    ↓
   الأجيال التالية
========================================================= */

function recalculateHorseAndDescendants(PDO $pdo, int $horseId, ?int $userId = null): void {
    $graph=(new \Horses\Models\HorseRepository($pdo))->graph($pdo->inTransaction());
    foreach (\Horses\Services\PedigreeIntegrity::order($graph,$horseId) as $id) {
        recalculateHorseResult($pdo,$id,$userId);
    }
}

/* =========================================================
   إعادة حساب كل الخيول

   تستخدم مرة واحدة بعد تعديل المنطق
   أو بعد استيراد بيانات قديمة.
========================================================= */

function recalculateAllHorses(PDO $pdo, ?int $userId = null): void {
    $own=!$pdo->inTransaction();if($own)$pdo->beginTransaction();
    try {
        $graph=(new \Horses\Models\HorseRepository($pdo))->graph(true);
        foreach (\Horses\Services\PedigreeIntegrity::order($graph) as $id) recalculateHorseResult($pdo,$id,$userId);
        if($own)$pdo->commit();
    }catch(Throwable $e){if($own&&$pdo->inTransaction())$pdo->rollBack();throw $e;}
}
