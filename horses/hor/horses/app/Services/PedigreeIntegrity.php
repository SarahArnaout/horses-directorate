<?php

declare(strict_types=1);

namespace Horses\Services;

use Horses\Models\HorseRepository;
use PDO;
use RuntimeException;

final class PedigreeIntegrity
{
    public static function parents(array $row): array
    {
        return array_values(
            array_unique(
                array_filter([
                    (int) ($row['father_horse_id'] ?? 0),
                    (int) ($row['mother_horse_id'] ?? 0)
                ])
            )
        );
    }

    /** Kahn ordering of a whole graph or the reachable descendant subgraph. */
    public static function order(array $graph, ?int $root = null): array
    {
        $children = [];

        foreach ($graph as $id => $row)
            foreach (self::parents($row) as $p)
                $children[$p][] = (int) $id;

        if ($root !== null) {
            if (!isset($graph[$root]))
                throw new RuntimeException('الخيل غير موجود.');

            $set = [];
            $queue = [$root];

            for ($i = 0; $i < count($queue); $i++) {
                $id = $queue[$i];

                if (isset($set[$id]))
                    continue;

                $set[$id] = true;

                foreach ($children[$id] ?? [] as $c)
                    if (!isset($set[$c]))
                        $queue[] = $c;
            }
        } else {
            $set = array_fill_keys(array_keys($graph), true);
        }

        $degree = [];

        foreach ($set as $id => $_) {
            $degree[$id] = 0;

            foreach (self::parents($graph[$id]) as $p)
                if (isset($set[$p]))
                    $degree[$id]++;
        }

        $ready = [];

        foreach ($degree as $id => $d)
            if ($d === 0)
                $ready[] = (int) $id;

        sort($ready);

        $out = [];

        for ($i = 0; $i < count($ready); $i++) {
            $id = $ready[$i];

            $out[] = $id;

            foreach ($children[$id] ?? [] as $c)
                if (isset($degree[$c]) && --$degree[$c] === 0)
                    $ready[] = $c;
        }

        if (count($out) !== count($set))
            throw new RuntimeException(
                'توجد علاقة نسب دائرية. يجب مراجعة السجل قبل المتابعة.'
            );

        return $out;
    }

    public static function validDate(string $date): bool
    {
        $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $d !== false &&
            $d->format('Y-m-d') === $date &&
            $date <= date('Y-m-d');
    }

    /** Validate changed edges/identity, without retroactively rejecting unrelated legacy dates. */
    public static function validate(
        array $graph,
        int $id,
        array $proposed
    ): void {
        $old = $graph[$id] ?? [];

        $row = array_replace($old, $proposed);

        $date = (string) ($row['birth_date'] ?? '');
        $gender = (string) ($row['gender'] ?? '');

        if (
            !self::validDate($date) ||
            !in_array($gender, ['M', 'F'], true)
        )
            throw new RuntimeException(
                'تاريخ الميلاد أو الجنس غير صحيح.'
            );

        foreach ([
            'father_horse_id' => 'M',
            'mother_horse_id' => 'F'
        ] as $field => $expected) {
            $p = (int) ($row[$field] ?? 0);

            if (!$p)
                continue;

            if ($p === $id || !isset($graph[$p]))
                throw new RuntimeException('علاقة نسب غير صحيحة.');

            $parent = $graph[$p];

            if ($parent['gender'] !== $expected)
                throw new RuntimeException('جنس الأب أو الأم غير مطابق.');

            if (
                (
                    (int) ($old[$field] ?? 0) !== $p ||
                    ($old['birth_date'] ?? null) !== $date
                ) &&
                $parent['birth_date'] >= $date
            )
                throw new RuntimeException(
                    'يجب أن يكون الأب والأم أكبر عمراً من المولود.'
                );
        }

        if (
            !empty($row['father_horse_id']) &&
            (int) $row['father_horse_id'] ===
            (int) ($row['mother_horse_id'] ?? 0)
        )
            throw new RuntimeException(
                'لا يمكن أن يكون الأب والأم نفس الخيل.'
            );

        foreach ($graph as $child) {
            foreach ([
                'father_horse_id' => 'M',
                'mother_horse_id' => 'F'
            ] as $field => $expected) {
                if (
                    $id > 0 &&
                    (int) ($child[$field] ?? 0) === $id
                ) {
                    if ($gender !== $expected)
                        throw new RuntimeException(
                            'تغيير الجنس يتعارض مع سجل الذرية.'
                        );

                    if (
                        ($old['birth_date'] ?? null) !== $date &&
                        $date >= $child['birth_date']
                    )
                        throw new RuntimeException(
                            'تاريخ الميلاد يتعارض مع سجل الذرية.'
                        );
                }
            }
        }

        $graph[$id] = $row;

        self::order($graph);
    }

    public static function assertMotherInterval(
        PDO $db,
        int $id,
        int $mother,
        string $date
    ): void {
        if (!$mother)
            return;

        $q = $db->prepare(
            'SELECT id FROM horses WHERE mother_horse_id=? AND id<>? AND birth_date BETWEEN DATE_SUB(?,INTERVAL 11 MONTH) AND DATE_ADD(?,INTERVAL 11 MONTH) LIMIT 1'
        );

        $q->execute([
            $mother,
            $id,
            $date,
            $date
        ]);

        if ($q->fetchColumn())
            throw new RuntimeException(
                'يوجد مولود آخر لنفس الأم ضمن الفترة المحددة (11 شهراً).'
            );
    }

    /** Generic edit must not bypass the specialized ownership, tattoo and parentage workflows. */
    public static function guardProfile(
        PDO $db,
        int $id,
        array $new
    ): void {
        $graph = (new HorseRepository($db))->graph(true);

        $old = $graph[$id] ?? null;

        if (!$old)
            throw new RuntimeException('الخيل غير موجود.');

        foreach ([
            'current_owner_id',
            'father_horse_id',
            'mother_horse_id',
            'father_sample_number',
            'mother_sample_number',
            'tattoo_number',
            'ueln',
            'tattoo_status'
        ] as $field) {
            if (
                array_key_exists($field, $new) &&
                (string) ($new[$field] ?? '') !==
                (string) ($old[$field] ?? '')
            )
                throw new RuntimeException(
                    'تعديل الملكية أو النسب أو الوشم يتم من الإجراء المخصص، وليس من تعديل البيانات العامة.'
                );
        }

        self::validate($graph, $id, $new);

        if (
            isset($new['birth_date']) &&
            $new['birth_date'] !== $old['birth_date']
        )
            self::assertMotherInterval(
                $db,
                $id,
                (int) $old['mother_horse_id'],
                $new['birth_date']
            );
    }
}
