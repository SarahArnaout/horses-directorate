<?php
declare(strict_types=1);

require dirname(__DIR__,2) . '/includes/auth_check.php';
require dirname(__DIR__,2) . '/db.php';

if (($currentUser['role_code'] ?? '') === 'WEBSITE_ADMIN') {
    header('Location: ' . BASE_URL . '/site_admin/index.php');
    exit;
}

$activePage = 'dashboard';

$config = [
    'ADMIN' => [
        'title' => 'لوحة مدير النظام',
        'desc'  => 'الملخص الشهري لجميع دوائر النظام.'
    ],
    'SAMPLES_DEPARTMENT' => [
        'title' => 'لوحة دائرة العينات',
        'desc'  => 'تحليل العينات ونتائج المختبر.'
    ],
    'REGISTRATION_DEPARTMENT' => [
        'title' => 'لوحة دائرة التسجيل',
        'desc'  => 'تحليل بيانات التسجيل والمالكين والمولدين.'
    ],
    'IMPORT_EXPORT_DEPARTMENT' => [
        'title' => 'لوحة دائرة الاستيراد والتصدير',
        'desc'  => 'تحليل عمليات الاستيراد والتصدير شهرياً.'
    ],
    'EVENTS_DEPARTMENT' => [
        'title' => 'لوحة دائرة المهرجانات والفعاليات',
        'desc'  => 'تحليل الفعاليات المسجلة شهرياً.'
    ],
    'PEDIGREE_DEPARTMENT' => [
        'title' => 'لوحة دائرة الأنساب',
        'desc'  => 'تحليل الخيول التي تم إدراجها في كتب الأنساب.'
    ],
];

$roleCode = (string)($currentUser['role_code'] ?? '');
$page = $config[$roleCode] ?? [
    'title' => 'لوحة التحكم',
    'desc'  => 'ملخص بيانات النظام.'
];

function tableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM information_schema.tables
        WHERE table_schema = DATABASE()
          AND table_name = ?
    ");
    $stmt->execute([$table]);
    return (bool)$stmt->fetchColumn();
}

function columnExists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM information_schema.columns
        WHERE table_schema = DATABASE()
          AND table_name = ?
          AND column_name = ?
    ");
    $stmt->execute([$table, $column]);
    return (bool)$stmt->fetchColumn();
}

function countTable(PDO $pdo, string $table): int
{
    if (!tableExists($pdo, $table)) {
        return 0;
    }

    // أسماء الجداول هنا ثابتة من الكود وليست مدخلة من المستخدم.
    return (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}

function monthlyCounts(
    PDO $pdo,
    string $table,
    string $dateColumn,
    int $year
): array {
    $result = array_fill(1, 12, 0);

    if (
        !tableExists($pdo, $table) ||
        !columnExists($pdo, $table, $dateColumn)
    ) {
        return $result;
    }

    $sql = "
        SELECT
            MONTH(`$dateColumn`) AS month_no,
            COUNT(*) AS total
        FROM `$table`
        WHERE `$dateColumn` IS NOT NULL
          AND YEAR(`$dateColumn`) = ?
        GROUP BY MONTH(`$dateColumn`)
        ORDER BY MONTH(`$dateColumn`)
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$year]);

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $month = (int)$row['month_no'];
        if ($month >= 1 && $month <= 12) {
            $result[$month] = (int)$row['total'];
        }
    }

    return $result;
}

function cumulativeMonthlyHorses(PDO $pdo, int $year): array
{
    $monthly = monthlyCounts($pdo, 'horses', 'created_at', $year);
    $beforeYear = 0;

    if (
        tableExists($pdo, 'horses') &&
        columnExists($pdo, 'horses', 'created_at')
    ) {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM horses
            WHERE created_at < ?
        ");
        $stmt->execute([$year . '-01-01 00:00:00']);
        $beforeYear = (int)$stmt->fetchColumn();
    }

    $result = [];
    $running = $beforeYear;

    for ($month = 1; $month <= 12; $month++) {
        $running += (int)$monthly[$month];
        $result[$month] = $running;
    }

    return $result;
}

function firstExistingColumn(
    PDO $pdo,
    string $table,
    array $candidates
): ?string {
    foreach ($candidates as $column) {
        if (columnExists($pdo, $table, $column)) {
            return $column;
        }
    }
    return null;
}

function firstExistingTable(
    PDO $pdo,
    array $candidates
): ?string {
    foreach ($candidates as $table) {
        if (tableExists($pdo, $table)) {
            return $table;
        }
    }
    return null;
}

$year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);
if (!$year || $year < 2000 || $year > 2100) {
    $year = (int)date('Y');
}

$monthLabels = [
    'كانون الثاني',
    'شباط',
    'آذار',
    'نيسان',
    'أيار',
    'حزيران',
    'تموز',
    'آب',
    'أيلول',
    'تشرين الأول',
    'تشرين الثاني',
    'كانون الأول'
];

/* =========================================
   الإحصائيات العامة
========================================= */

$totalHorses = countTable($pdo, 'horses');
$totalSamples = countTable($pdo, 'samples');
$totalOwners = countTable($pdo, 'owners');
$totalBreeders = countTable($pdo, 'breeders');

$tattooedHorses = 0;
if (
    tableExists($pdo, 'horses') &&
    columnExists($pdo, 'horses', 'tattoo_status')
) {
    $tattooedHorses = (int)$pdo->query("
        SELECT COUNT(*)
        FROM horses
        WHERE tattoo_status = 'TATTOOED'
    ")->fetchColumn();
}


$deadHorses = 0;
$deathCondition = null;

/*
 * دعم جميع الطرق التي استُخدمت في المشروع لتسجيل النفوق.
 * أول عمود موجود فعلياً هو الذي سيتم اعتماده.
 */
if (tableExists($pdo, 'horses')) {

    if (columnExists($pdo, 'horses', 'death_date')) {
        $deathCondition = "death_date IS NOT NULL";

    } elseif (columnExists($pdo, 'horses', 'is_deceased')) {
        $deathCondition = "is_deceased = 1";

    } elseif (columnExists($pdo, 'horses', 'is_dead')) {
        $deathCondition = "is_dead = 1";

    } elseif (columnExists($pdo, 'horses', 'deceased')) {
        $deathCondition = "deceased = 1";

    } elseif (columnExists($pdo, 'horses', 'status')) {
        $deathCondition =
            "UPPER(TRIM(status)) IN ('DEAD','DECEASED')";
    }
}

if ($deathCondition !== null) {
    $deadHorses = (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM horses
            WHERE $deathCondition
        ")
        ->fetchColumn();
}

$notTattooedYet = 0;
if (
    tableExists($pdo, 'horses') &&
    columnExists($pdo, 'horses', 'tattoo_status')
) {
    $notTattooedYet = (int)$pdo->query("
        SELECT COUNT(*)
        FROM horses
        WHERE tattoo_status <> 'TATTOOED'
    ")->fetchColumn();
}

$totalEvents = 0;

if (tableExists($pdo, 'events')) {
    $totalEvents = (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM events
        ")
        ->fetchColumn();
}

$totalImportExportOperations = 0;
if (tableExists($pdo, 'import_export_operations')) {
    $totalImportExportOperations = (int)$pdo
        ->query("SELECT COUNT(*) FROM import_export_operations")
        ->fetchColumn();
}

$maleHorses = 0;
$femaleHorses = 0;

if (tableExists($pdo, 'horses')) {
    $genderRows = $pdo->query("
        SELECT gender, COUNT(*) AS total
        FROM horses
        GROUP BY gender
    ")->fetchAll(PDO::FETCH_ASSOC);

    foreach ($genderRows as $row) {
        if ($row['gender'] === 'M') {
            $maleHorses = (int)$row['total'];
        } elseif ($row['gender'] === 'F') {
            $femaleHorses = (int)$row['total'];
        }
    }
}

$horsesEndOfMonth = cumulativeMonthlyHorses($pdo, $year);


/* HORSE AGE + GOVERNORATE ANALYTICS */
$horseAgeGroups = ['foal'=>0,'yearling'=>0,'young'=>0,'adult'=>0];
if (tableExists($pdo,'horses') && columnExists($pdo,'horses','birth_date')) {
    $ageStmt=$pdo->query("SELECT CASE WHEN birth_date > CURRENT_DATE THEN NULL WHEN TIMESTAMPDIFF(MONTH,birth_date,CURRENT_DATE) BETWEEN 1 AND 11 THEN 'foal' WHEN TIMESTAMPDIFF(MONTH,birth_date,CURRENT_DATE) BETWEEN 12 AND 23 THEN 'yearling' WHEN TIMESTAMPDIFF(MONTH,birth_date,CURRENT_DATE) BETWEEN 24 AND 47 THEN 'young' WHEN TIMESTAMPDIFF(MONTH,birth_date,CURRENT_DATE) >= 48 THEN 'adult' ELSE NULL END age_group, COUNT(*) total FROM horses WHERE birth_date IS NOT NULL GROUP BY age_group");
    foreach($ageStmt->fetchAll(PDO::FETCH_ASSOC) as $row){$k=(string)($row['age_group']??'');if(isset($horseAgeGroups[$k]))$horseAgeGroups[$k]=(int)$row['total'];}
}
$governorateHorseStats=[];
if(tableExists($pdo,'horses') && tableExists($pdo,'governorates')){
    $govStmt=$pdo->query("SELECT g.id,g.name_ar,g.name_en,COUNT(h.id) total,SUM(CASE WHEN h.gender='M' THEN 1 ELSE 0 END) males,SUM(CASE WHEN h.gender='F' THEN 1 ELSE 0 END) females FROM governorates g LEFT JOIN horses h ON h.governorate_id=g.id GROUP BY g.id,g.name_ar,g.name_en ORDER BY g.id");
    $governorateHorseStats=$govStmt->fetchAll(PDO::FETCH_ASSOC);
}

/* =========================================
   العينات
========================================= */

$matchedSamples = 0;
$excludedSamples = 0;
$underTestSamples = 0;

if (tableExists($pdo, 'samples') && columnExists($pdo, 'samples', 'laboratory_result')) {
    $sampleRows = $pdo->query("
        SELECT laboratory_result, COUNT(*) AS total
        FROM samples
        GROUP BY laboratory_result
    ")->fetchAll(PDO::FETCH_ASSOC);

    foreach ($sampleRows as $row) {
        $status = (string)$row['laboratory_result'];
        $count = (int)$row['total'];

        if ($status === 'BOTH_PARENTS_MATCH') {
            $matchedSamples += $count;
        }

        if (in_array($status, [
            'MOTHER_EXCLUDED',
            'FATHER_EXCLUDED',
            'BOTH_PARENTS_EXCLUDED'
        ], true)) {
            $excludedSamples += $count;
        }

        if ($status === 'UNDER_TEST') {
            $underTestSamples += $count;
        }
    }
}

/* =========================================
   المهرجانات
========================================= */

$eventsTable = firstExistingTable($pdo, ['events']);
$eventsDateColumn = $eventsTable
    ? firstExistingColumn(
        $pdo,
        $eventsTable,
        ['event_date', 'start_date', 'date', 'created_at']
    )
    : null;

$eventsMonthly = ($eventsTable && $eventsDateColumn)
    ? monthlyCounts($pdo, $eventsTable, $eventsDateColumn, $year)
    : array_fill(1, 12, 0);


/*
 * جدول events في المشروع يحتوي فعلياً على:
 * arabic_name, english_name, event_type, location,
 * start_date, end_date.
 */
$eventsList = [];
$currentEventsCount = 0;
$upcomingEventsCount = 0;

if (tableExists($pdo, 'events')) {

    $eventsListStmt =
        $pdo->query("
            SELECT
                id,
                arabic_name AS event_name,
                english_name,
                event_type,
                location,
                start_date,
                end_date
            FROM events
            ORDER BY
                CASE
                    WHEN end_date IS NULL
                         OR end_date >= CURDATE()
                    THEN 0
                    ELSE 1
                END,
                start_date ASC,
                id DESC
            LIMIT 20
        ");

    $eventsList =
        $eventsListStmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    $currentEventsCount =
        (int)$pdo
            ->query("
                SELECT COUNT(*)
                FROM events
                WHERE
                    start_date <= CURDATE()
                    AND (
                        end_date IS NULL
                        OR end_date >= CURDATE()
                    )
            ")
            ->fetchColumn();

    $upcomingEventsCount =
        (int)$pdo
            ->query("
                SELECT COUNT(*)
                FROM events
                WHERE start_date > CURDATE()
            ")
            ->fetchColumn();
}

/* =========================================
   الاستيراد والتصدير
========================================= */

$importMonthly = array_fill(1, 12, 0);
$exportMonthly = array_fill(1, 12, 0);

if (
    tableExists($pdo, 'import_export_operations') &&
    columnExists($pdo, 'import_export_operations', 'operation_date') &&
    columnExists($pdo, 'import_export_operations', 'operation_type')
) {
    $stmt = $pdo->prepare("
        SELECT
            MONTH(operation_date) AS month_no,
            operation_type,
            COUNT(*) AS total
        FROM import_export_operations
        WHERE YEAR(operation_date) = ?
        GROUP BY MONTH(operation_date), operation_type
        ORDER BY MONTH(operation_date)
    ");
    $stmt->execute([$year]);

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $month = (int)$row['month_no'];
        if ($month < 1 || $month > 12) {
            continue;
        }

        if ($row['operation_type'] === 'IMPORT') {
            $importMonthly[$month] = (int)$row['total'];
        } elseif ($row['operation_type'] === 'EXPORT') {
            $exportMonthly[$month] = (int)$row['total'];
        }
    }
}

/* =========================================
   كتب الأنساب المطبوعة
   يدعم أكثر من اسم محتمل للجدول الذي أنشئ سابقاً.
========================================= */

$pedigreePrintTable = firstExistingTable($pdo, [
    'pedigree_book_printed_horses',
    'pedigree_book_horses',
    'pedigree_book_prints',
    'pedigree_book_archive',
    'pedigree_book_records'
]);

$pedigreePrintedTotal = 0;
$pedigreePrintedMonthly = array_fill(1, 12, 0);

$pedigreeNotPrintedTotal = 0;

if ($pedigreePrintTable) {
    $horseIdColumn = firstExistingColumn(
        $pdo,
        $pedigreePrintTable,
        ['horse_id', 'tattoo_number']
    );

    $printDateColumn = firstExistingColumn(
        $pdo,
        $pedigreePrintTable,
        ['printed_at', 'created_at', 'print_date', 'printed_date']
    );

    if ($horseIdColumn) {
        $pedigreePrintedTotal = (int)$pdo->query("
            SELECT COUNT(DISTINCT `$horseIdColumn`)
            FROM `$pedigreePrintTable`
        ")->fetchColumn();
    } else {
        $pedigreePrintedTotal = countTable($pdo, $pedigreePrintTable);
    }

    if ($printDateColumn) {
        $pedigreePrintedMonthly = monthlyCounts(
            $pdo,
            $pedigreePrintTable,
            $printDateColumn,
            $year
        );
    }
}


if ($pedigreePrintTable) {
    $pedigreeNotPrintedTotal =
        max(
            0,
            $totalHorses - $pedigreePrintedTotal
        );
} else {
    $pedigreeNotPrintedTotal = $totalHorses;
}


/* =========================================
   مهام الدوائر - Dashboard Tasks
========================================= */

$tasks = [];

/* العينات */
$samplesUnderTestTask = 0;
$matchedNotTattooedTask = 0;
$excludedSamplesTask = 0;

if (tableExists($pdo, 'samples')) {

    if (columnExists($pdo, 'samples', 'laboratory_result')) {
        $samplesUnderTestTask = (int)$pdo->query("
            SELECT COUNT(*)
            FROM samples
            WHERE laboratory_result = 'UNDER_TEST'
        ")->fetchColumn();

        $excludedSamplesTask = (int)$pdo->query("
            SELECT COUNT(*)
            FROM samples
            WHERE laboratory_result IN (
                'MOTHER_EXCLUDED',
                'FATHER_EXCLUDED',
                'BOTH_PARENTS_EXCLUDED'
            )
        ")->fetchColumn();
    }

    if (
        tableExists($pdo, 'horses') &&
        columnExists($pdo, 'horses', 'tattoo_status') &&
        columnExists($pdo, 'samples', 'horse_id') &&
        columnExists($pdo, 'samples', 'laboratory_result')
    ) {
        $matchedNotTattooedTask = (int)$pdo->query("
            SELECT COUNT(DISTINCT h.id)
            FROM horses h
            INNER JOIN samples s
                ON s.horse_id = h.id
            WHERE
                s.laboratory_result = 'BOTH_PARENTS_MATCH'
                AND h.tattoo_status <> 'TATTOOED'
        ")->fetchColumn();
    }
}

/* التسجيل */
$horsesWithoutOwnerTask = 0;
$horsesWithoutBreederTask = 0;

if (tableExists($pdo, 'horses')) {

    if (columnExists($pdo, 'horses', 'current_owner_id')) {
        $horsesWithoutOwnerTask = (int)$pdo->query("
            SELECT COUNT(*)
            FROM horses
            WHERE current_owner_id IS NULL
        ")->fetchColumn();
    }

    if (columnExists($pdo, 'horses', 'breeder_id')) {
        $horsesWithoutBreederTask = (int)$pdo->query("
            SELECT COUNT(*)
            FROM horses
            WHERE breeder_id IS NULL
        ")->fetchColumn();
    }
}

/* الفعاليات */
$eventsNext7DaysTask = 0;
$eventsActiveTask = 0;

if (tableExists($pdo, 'events')) {
    $eventsNext7DaysTask = (int)$pdo->query("
        SELECT COUNT(*)
        FROM events
        WHERE
            start_date > CURDATE()
            AND start_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ")->fetchColumn();

    $eventsActiveTask = (int)$pdo->query("
        SELECT COUNT(*)
        FROM events
        WHERE
            start_date <= CURDATE()
            AND (
                end_date IS NULL
                OR end_date >= CURDATE()
            )
    ")->fetchColumn();
}

/* الاستيراد والتصدير */
$recentImportExportTask = 0;
$importOperationsTask = 0;
$exportOperationsTask = 0;

if (tableExists($pdo, 'import_export_operations')) {

    $recentImportExportTask = (int)$pdo->query("
        SELECT COUNT(*)
        FROM import_export_operations
        WHERE operation_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    ")->fetchColumn();

    $importOperationsTask = (int)$pdo->query("
        SELECT COUNT(*)
        FROM import_export_operations
        WHERE operation_type = 'IMPORT'
    ")->fetchColumn();

    $exportOperationsTask = (int)$pdo->query("
        SELECT COUNT(*)
        FROM import_export_operations
        WHERE operation_type = 'EXPORT'
    ")->fetchColumn();
}

/* الأنساب */
$pedigreeMissingTask = $pedigreeNotPrintedTotal;

/*
 * نبني قائمة المهام حسب الدائرة.
 * لا نعرض "مهمة" غير قابلة للاشتقاق من قاعدة البيانات الحالية.
 */
if ($roleCode === 'SAMPLES_DEPARTMENT') {

    $tasks = [
        [
            'title' => 'عينات تنتظر نتيجة المختبر',
            'count' => $samplesUnderTestTask,
            'desc'  => 'عينات حالتها قيد الاختبار وتحتاج متابعة النتيجة.',
            'icon'  => '⌛',
            'level' => $samplesUnderTestTask > 0 ? 'urgent' : 'done'
        ],
        [
            'title' => 'خيول مطابقة وجاهزة للوشم',
            'count' => $matchedNotTattooedTask,
            'desc'  => 'نتيجة الأبوين مطابقة لكن الخيل لم تُوشم بعد.',
            'icon'  => '⌁',
            'level' => $matchedNotTattooedTask > 0 ? 'attention' : 'done'
        ],
        [
            'title' => 'عينات مستبعدة تحتاج مراجعة',
            'count' => $excludedSamplesTask,
            'desc'  => 'نتائج استبعاد للأب أو الأم أو كليهما.',
            'icon'  => '!',
            'level' => $excludedSamplesTask > 0 ? 'urgent' : 'done'
        ]
    ];

} elseif ($roleCode === 'REGISTRATION_DEPARTMENT') {

    $tasks = [
        [
            'title' => 'خيول بدون مالك حالي',
            'count' => $horsesWithoutOwnerTask,
            'desc'  => 'سجلات خيل تحتاج ربط مالك حالي.',
            'icon'  => '◎',
            'level' => $horsesWithoutOwnerTask > 0 ? 'attention' : 'done'
        ],
        [
            'title' => 'خيول بدون مولد',
            'count' => $horsesWithoutBreederTask,
            'desc'  => 'سجلات خيل تحتاج استكمال بيانات المولد.',
            'icon'  => '◉',
            'level' => $horsesWithoutBreederTask > 0 ? 'attention' : 'done'
        ],
        [
            'title' => 'خيول غير موشومة',
            'count' => $notTattooedYet,
            'desc'  => 'للمراجعة قبل استكمال إجراءات التسجيل.',
            'icon'  => '⌁',
            'level' => $notTattooedYet > 0 ? 'normal' : 'done'
        ]
    ];

} elseif ($roleCode === 'EVENTS_DEPARTMENT') {

    $tasks = [
        [
            'title' => 'فعاليات تبدأ خلال 7 أيام',
            'count' => $eventsNext7DaysTask,
            'desc'  => 'فعاليات قريبة تحتاج تجهيز ومتابعة.',
            'icon'  => '◫',
            'level' => $eventsNext7DaysTask > 0 ? 'urgent' : 'done'
        ],
        [
            'title' => 'فعاليات جارية الآن',
            'count' => $eventsActiveTask,
            'desc'  => 'فعاليات تاريخها الحالي بين البداية والنهاية.',
            'icon'  => '●',
            'level' => $eventsActiveTask > 0 ? 'attention' : 'done'
        ],
        [
            'title' => 'إجمالي الفعاليات القادمة',
            'count' => $upcomingEventsCount,
            'desc'  => 'فعاليات مسجلة بتاريخ بداية قادم.',
            'icon'  => '›',
            'level' => 'normal'
        ]
    ];

} elseif ($roleCode === 'IMPORT_EXPORT_DEPARTMENT') {

    $tasks = [
        [
            'title' => 'عمليات آخر 30 يوماً',
            'count' => $recentImportExportTask,
            'desc'  => 'عمليات حديثة للاستيراد والتصدير تحتاج متابعة السجلات.',
            'icon'  => '⇄',
            'level' => $recentImportExportTask > 0 ? 'attention' : 'done'
        ],
        [
            'title' => 'عمليات الاستيراد',
            'count' => $importOperationsTask,
            'desc'  => 'إجمالي عمليات الاستيراد المسجلة.',
            'icon'  => '↓',
            'level' => 'normal'
        ],
        [
            'title' => 'عمليات التصدير',
            'count' => $exportOperationsTask,
            'desc'  => 'إجمالي عمليات التصدير المسجلة.',
            'icon'  => '↑',
            'level' => 'normal'
        ]
    ];

} elseif ($roleCode === 'PEDIGREE_DEPARTMENT') {

    $tasks = [
        [
            'title' => 'خيول لم يُطبع لها كتاب أنساب',
            'count' => $pedigreeMissingTask,
            'desc'  => 'خيول غير موجودة في سجل الكتب المطبوعة.',
            'icon'  => '▤',
            'level' => $pedigreeMissingTask > 0 ? 'urgent' : 'done'
        ],
        [
            'title' => 'خيول تم اعتمادها في الكتاب',
            'count' => $pedigreePrintedTotal,
            'desc'  => 'إجمالي الخيول المثبتة في سجل كتاب الأنساب.',
            'icon'  => '✓',
            'level' => 'normal'
        ],
        [
            'title' => 'خيول بدون مالك حالي',
            'count' => $horsesWithoutOwnerTask,
            'desc'  => 'يفضل استكمال بياناتها قبل إصدار الوثائق.',
            'icon'  => '◎',
            'level' => $horsesWithoutOwnerTask > 0 ? 'attention' : 'done'
        ]
    ];

} else {

    $tasks = [
        [
            'title' => 'عينات قيد الاختبار',
            'count' => $samplesUnderTestTask,
            'desc'  => 'تحتاج متابعة من دائرة العينات.',
            'icon'  => '⌛',
            'level' => $samplesUnderTestTask > 0 ? 'urgent' : 'done'
        ],
        [
            'title' => 'خيول جاهزة للوشم',
            'count' => $matchedNotTattooedTask,
            'desc'  => 'مطابقة ولم تُوشم بعد.',
            'icon'  => '⌁',
            'level' => $matchedNotTattooedTask > 0 ? 'attention' : 'done'
        ],
        [
            'title' => 'فعاليات خلال 7 أيام',
            'count' => $eventsNext7DaysTask,
            'desc'  => 'تحتاج متابعة دائرة الفعاليات.',
            'icon'  => '◫',
            'level' => $eventsNext7DaysTask > 0 ? 'urgent' : 'done'
        ],
        [
            'title' => 'خيول بلا كتاب أنساب',
            'count' => $pedigreeMissingTask,
            'desc'  => 'تحتاج متابعة دائرة الأنساب.',
            'icon'  => '▤',
            'level' => $pedigreeMissingTask > 0 ? 'attention' : 'done'
        ]
    ];
}

/* =========================================
   Admin monthly summary
========================================= */

$horsesMonthlyAdded = monthlyCounts($pdo, 'horses', 'created_at', $year);
$samplesMonthly = monthlyCounts($pdo, 'samples', 'created_at', $year);
$ownersMonthly = monthlyCounts($pdo, 'owners', 'created_at', $year);
$breedersMonthly = monthlyCounts($pdo, 'breeders', 'created_at', $year);

$monthlyOperations = [];
for ($m = 1; $m <= 12; $m++) {
    $monthlyOperations[$m] =
        (int)$importMonthly[$m] +
        (int)$exportMonthly[$m];
}


$totalImports = array_sum($importMonthly);
$totalExports = array_sum($exportMonthly);

function js(array $value): string
{
    return json_encode(
        array_values($value),
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_NUMERIC_CHECK
    );
}


/* =========================================
   أعلى المحافظات + نسب الملخص
========================================= */

$topGovernorates = $governorateHorseStats;

usort(
    $topGovernorates,
    static fn(array $a, array $b): int =>
        ((int)$b['total']) <=> ((int)$a['total'])
);

$topGovernorates = array_slice(
    $topGovernorates,
    0,
    5
);

$malePercent =
    $totalHorses > 0
        ? round(
            ($maleHorses / $totalHorses) * 100,
            1
        )
        : 0;

$femalePercent =
    $totalHorses > 0
        ? round(
            ($femaleHorses / $totalHorses) * 100,
            1
        )
        : 0;

$tattooedPercent =
    $totalHorses > 0
        ? round(
            ($tattooedHorses / $totalHorses) * 100,
            1
        )
        : 0;

$dashboardUpdatedAt =
    date('Y-m-d H:i');

function dashboardDateAr(?string $date): string
{
    if (!$date) {
        return '—';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return $date;
    }

    return date('Y-m-d', $timestamp);
}
require dirname(__DIR__) . '/Views/dashboard.php';
