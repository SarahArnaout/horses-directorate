<?php

// Shared server-side filters. Call only after the page's authorization check.
function horseSearchValue(string $key): string {
    $v = $_GET[$key] ?? '';

    return is_string($v) ? trim($v) : '';
}

function horseSearchFields(string $mode): array {

    $f = [
        'search' => 'بحث عام',
        'arabic_name' => 'الاسم العربي',
        'english_name' => 'الاسم الإنكليزي',
        'birth_from' => 'الميلاد من',
        'birth_to' => 'الميلاد إلى',
        'governorate_id' => 'المحافظة',
        'mother_name' => 'الأم',
        'father_name' => 'الأب',
        'gender' => 'الجنس',
        'horse_type' => 'التصنيف',
        'origin_type' => 'الأصل',
        'breeder_id' => 'المولد',
        'halter_id' => 'الرسن',
        'tattoo_number' => 'رقم الوشم'
    ];

    if (
        in_array(
            $mode,
            ['registration', 'samples', 'results', 'excluded', 'reports', 'resend'],
            true
        )
    )
        $f += [
            'sample_from' => 'رقم العينة من',
            'sample_to' => 'رقم العينة إلى',
            'parcel_number' => 'رقم الطرد',
            'result' => 'نتيجة المختبر',
            'lab_number' => 'رقم المختبر',
            'tattoo_status' => 'حالة الوشم'
        ];

    if (
        in_array(
            $mode,
            ['registration', 'samples', 'reports', 'pedigree'],
            true
        )
    )
        $f += [
            'owner_id' => 'المالك'
        ];

    if ($mode === 'registration')
        $f += [
            'deceased_status' => 'حالة الحياة'
        ];

    if ($mode === 'pedigree')
        $f += [
            'tattoo_from' => 'الوشم من',
            'tattoo_to' => 'الوشم إلى'
        ];

    if ($mode === 'results')
        $f += [
            'without_lab' => 'فقط بدون رقم مختبر'
        ];

    return $f;
}

function horseSearchOptions(string $key, string $mode): array {

    $options = [
        'gender' => [
            'M' => 'ذكر',
            'F' => 'أنثى'
        ],

        'horse_type' => [
            'A' => 'A',
            'B' => 'B',
            'C' => 'C'
        ],

        'origin_type' => [
            'ARABIC' => 'عربي',
            'ARABIC_NATIONAL' => 'عربي وطني',
            'ARABIC_WAHO' => 'عربي واهو',
            'FOREIGN' => 'أجنبي'
        ],

        'result' => [
            'UNDER_TEST' => 'قيد الاختبار',
            'BOTH_PARENTS_MATCH' => 'مطابق للطرفين',
            'MOTHER_EXCLUDED' => 'مستبعد الأم',
            'FATHER_EXCLUDED' => 'مستبعد الأب',
            'BOTH_PARENTS_EXCLUDED' => 'مستبعد الطرفين'
        ],

        'tattoo_status' => [
            'NOT_TATTOOED' => 'لم يتم الوشم',
            'PENDING_TATTOO' => 'قيد الوشم',
            'TATTOOED' => 'تم الوشم'
        ],

        'deceased_status' => [
            '0' => 'حي',
            '1' => 'نافق'
        ]
    ];

    if ($key === 'result' && $mode === 'excluded')
        return array_slice($options['result'], 2, null, true);

    return $options[$key] ?? [];
}

function horseSearchApply(
    string $mode,
    array &$where,
    array &$params
): void {

    $sample = in_array(
        $mode,
        ['registration', 'samples', 'results', 'excluded', 'reports', 'resend'],
        true
    );

    $add = static function (string $sql, $value) use (&$where, &$params) {
        $where[] = $sql;
        $params[] = $value;
    };

    foreach (horseSearchFields($mode) as $key => $label) {

        $v = horseSearchValue($key);

        if ($key === 'result' && $v === '' && $mode === 'registration')
            $v = horseSearchValue('lab_result');

        if ($v === '')
            continue;

        if ($key === 'search') {

            $cols = [
                'h.arabic_name',
                'h.english_name',
                'h.tattoo_number',
                'h.ueln',
                'h.color',
                'h.origin_type',
                'h.notes',
                'h.parcel_number',
                'h.father_sample_number',
                'h.mother_sample_number'
            ];

            if ($sample)
                $cols[] = 's.sample_number';

            if ($mode === 'resend')
                array_push(
                    $cols,
                    'sr.old_sample_number',
                    'sr.new_sample_number'
                );

            if ($mode === 'events')
                array_push(
                    $cols,
                    'ev.arabic_name',
                    'ev.english_name'
                );

            $parts = [];

            foreach ($cols as $col) {
                $parts[] = "$col LIKE ?";
                $params[] = '%' . $v . '%';
            }

            foreach ([
                'breeders' => 'breeder_id',
                'halters' => 'halter_id',
                'owners' => 'current_owner_id',
                'horses' => 'father_horse_id'
            ] as $table => $fk) {

                if (
                    $table === 'owners' &&
                    !in_array(
                        $mode,
                        ['registration', 'samples', 'reports', 'pedigree'],
                        true
                    )
                )
                    continue;

                $parts[] = "EXISTS (SELECT 1 FROM $table hs WHERE hs.id=h.$fk AND (hs.arabic_name LIKE ? OR hs.english_name LIKE ?))";

                array_push(
                    $params,
                    '%' . $v . '%',
                    '%' . $v . '%'
                );
            }

            $parts[] = 'EXISTS (SELECT 1 FROM horses hs WHERE hs.id=h.mother_horse_id AND (hs.arabic_name LIKE ? OR hs.english_name LIKE ?))';

            array_push(
                $params,
                '%' . $v . '%',
                '%' . $v . '%'
            );

            $parts[] = 'EXISTS (SELECT 1 FROM governorates hs WHERE hs.id=h.governorate_id AND hs.name_ar LIKE ?)';

            $params[] = '%' . $v . '%';

            $where[] = '(' . implode(' OR ', $parts) . ')';

            continue;
        }

        if (in_array($key, ['father_name', 'mother_name'], true)) {

            $fk = $key === 'father_name'
                ? 'father_horse_id'
                : 'mother_horse_id';

            $where[] = "EXISTS (SELECT 1 FROM horses hs WHERE hs.id=h.$fk AND (hs.arabic_name LIKE ? OR hs.english_name LIKE ?))";

            array_push(
                $params,
                '%' . $v . '%',
                '%' . $v . '%'
            );

            continue;
        }

        $opts = horseSearchOptions($key, $mode);

        if ($opts) {

            if (array_key_exists($v, $opts))
                $add(
                    (
                        $key === 'result'
                            ? 's.laboratory_result'
                            : 'h.' . (
                                $key === 'deceased_status'
                                    ? 'is_deceased'
                                    : $key
                            )
                    ) . ' = ?',
                    $v
                );

            continue;
        }

        if (
            in_array(
                $key,
                ['governorate_id', 'owner_id', 'breeder_id', 'halter_id'],
                true
            )
        ) {

            if (ctype_digit($v) && (int) $v > 0)
                $add(
                    'h.' . (
                        $key === 'owner_id'
                            ? 'current_owner_id'
                            : $key
                    ) . ' = ?',
                    (int) $v
                );

            continue;
        }

        if ($key === 'birth_from' || $key === 'birth_to') {

            $d = DateTime::createFromFormat('!Y-m-d', $v);

            if ($d && $d->format('Y-m-d') === $v)
                $add(
                    'h.birth_date ' . (
                        $key === 'birth_from'
                            ? '>='
                            : '<='
                    ) . ' ?',
                    $v
                );

            continue;
        }

        if ($key === 'sample_from' || $key === 'sample_to') {

            $add(
                's.sample_number ' . (
                    $key === 'sample_from'
                        ? '>='
                        : '<='
                ) . ' ?',
                $v
            );

            continue;
        }

        if ($key === 'tattoo_from' || $key === 'tattoo_to') {

            if (ctype_digit($v))
                $add(
                    'CAST(h.tattoo_number AS UNSIGNED) ' . (
                        $key === 'tattoo_from'
                            ? '>='
                            : '<='
                    ) . ' ?',
                    (int) $v
                );

            continue;
        }

        if ($key === 'without_lab') {

            if ($v === '1')
                $where[] = "(s.lab_number IS NULL OR s.lab_number='')";

            continue;
        }

        $add(
            (
                $key === 'lab_number'
                    ? 's.lab_number'
                    : 'h.' . $key
            ) . ' LIKE ?',
            '%' . $v . '%'
        );
    }
}

function horseSearchEscape($v): string {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
