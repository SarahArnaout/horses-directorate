<?php
declare(strict_types=1);

/**
 * تحويل اسم عربي إلى كتابة لاتينية تلقائية.
 * النتيجة لا تتجاوز 17 محرفاً لتوافق حقل horses.english_name.
 */
function horseArabicToEnglish(string $name): string
{
    $name = trim($name);
    $map = [
        'ا'=>'a','أ'=>'a','إ'=>'i','آ'=>'a','ء'=>'','ؤ'=>'o','ئ'=>'e',
        'ب'=>'b','ت'=>'t','ث'=>'th','ج'=>'j','ح'=>'h','خ'=>'kh','د'=>'d','ذ'=>'dh',
        'ر'=>'r','ز'=>'z','س'=>'s','ش'=>'sh','ص'=>'s','ض'=>'d','ط'=>'t','ظ'=>'z',
        'ع'=>'a','غ'=>'gh','ف'=>'f','ق'=>'q','ك'=>'k','ل'=>'l','م'=>'m','ن'=>'n',
        'ه'=>'h','ة'=>'a','و'=>'w','ي'=>'y','ى'=>'a','ﻻ'=>'la','لا'=>'la',
        'َ'=>'','ً'=>'','ُ'=>'','ٌ'=>'','ِ'=>'','ٍ'=>'','ْ'=>'','ّ'=>'','ـ'=>'',
    ];
    $out = strtr($name, $map);
    $out = preg_replace('/[^A-Za-z0-9]+/u', ' ', $out) ?? '';
    $out = preg_replace('/\s+/u', ' ', trim($out)) ?? '';
    if ($out === '') {
        $out = 'Horse';
    }
    $parts = preg_split('/\s+/', $out) ?: [];
    $out = implode('', array_map(static fn($p) => ucfirst(strtolower($p)), $parts));
    return mb_substr($out, 0, 17, 'UTF-8');
}

function uniqueHorseEnglishName(PDO $pdo, string $arabicName): string
{
    $base = horseArabicToEnglish($arabicName);
    $candidate = $base;
    $n = 2;
    $stmt = $pdo->prepare('SELECT id FROM horses WHERE english_name = ? LIMIT 1');
    while (true) {
        $stmt->execute([$candidate]);
        if (!$stmt->fetchColumn()) {
            return $candidate;
        }
        $suffix = (string)$n++;
        $candidate = mb_substr($base, 0, 17 - strlen($suffix), 'UTF-8') . $suffix;
    }
}
