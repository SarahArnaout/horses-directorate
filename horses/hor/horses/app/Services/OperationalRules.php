<?php

declare(strict_types=1);

namespace Horses\Services;

use RuntimeException;

final class OperationalRules
{
    public static function date(string $value): bool
    {
        return preg_match('/\A\d{4}-\d{2}-\d{2}\z/D', $value) === 1 &&
            (int) substr($value, 0, 4) >= 1000 &&
            checkdate(
                (int) substr($value, 5, 2),
                (int) substr($value, 8, 2),
                (int) substr($value, 0, 4)
            );
    }

    public static function transferDate(
        string $date,
        ?string $birth,
        ?string $latest,
        string $today
    ): void {
        if (
            !self::date($date) ||
            $date > $today ||
            ($birth && $date < $birth) ||
            ($latest && $date <= $latest)
        )
            throw new RuntimeException(
                'تاريخ النقل غير صالح أو يتعارض مع تاريخ الميلاد أو سجل الملكية السابق.'
            );
    }

    public static function eventDates(string $start, string $end): void
    {
        if (
            !self::date($start) ||
            (
                $end !== '' &&
                (!self::date($end) || $end < $start)
            )
        )
            throw new RuntimeException('تواريخ الفعالية غير صحيحة.');
    }

    public static function ids(mixed $values): array
    {
        if (!is_array($values) || count($values) > 1000)
            throw new RuntimeException('قائمة الخيول غير صالحة أو طويلة جداً.');

        $ids = [];

        foreach ($values as $value) {
            if (!is_int($value) && !is_string($value))
                throw new RuntimeException('معرف خيل غير صالح.');

            $id = filter_var(
                $value,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 1
                    ]
                ]
            );

            if ($id === false)
                throw new RuntimeException('معرف خيل غير صالح.');

            $ids[$id] = $id;
        }

        if (!$ids)
            throw new RuntimeException('يجب اختيار خيل واحد على الأقل.');

        $ids = array_values($ids);

        sort($ids, SORT_NUMERIC);

        return $ids;
    }

    public static function publicError(\Throwable $e): string
    {
        if ($e instanceof RuntimeException && !$e instanceof \PDOException)
            return $e->getMessage();

        error_log(
            'Operational error: ' .
            get_class($e) .
            ' at ' .
            basename($e->getFile()) .
            ':' .
            $e->getLine()
        );

        return 'تعذر إتمام العملية. يرجى مراجعة مسؤول النظام.';
    }
}
