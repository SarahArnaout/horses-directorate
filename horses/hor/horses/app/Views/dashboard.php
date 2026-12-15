<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

 <link rel="icon" type="image/jpeg" href="photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="photo/logo.jpeg">
    
    
<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width,initial-scale=1"
>

<title>
    <?= htmlspecialchars(
        $page['title'],
        ENT_QUOTES,
        'UTF-8'
    ) ?>
</title>

<link
    rel="preconnect"
    href="https://fonts.googleapis.com"
>

<link
    rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin
>

<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"
></script>

<link rel="stylesheet" href="<?= BASE_URL ?>/css/dashboard.css">

</head>

<body>

<div class="app-layout">

<?php require $sidebarFile; ?>

<main class="main-content dashboard-content">

<div class="dashboard-shell">

    <!-- =====================================
         HEADER
    ====================================== -->

    <section class="dashboard-top">

        <div class="dashboard-title">

            <div class="dashboard-icon">
                ◫
            </div>

            <div>

                <h1>
                    لوحة التحليلات
                </h1>

                <p>
                    <?= htmlspecialchars(
                        $page['desc'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <span class="department-note">
                    <?= htmlspecialchars(
                        $page['title'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

            </div>

        </div>


        <div class="dashboard-controls">

            <div class="updated-at">
                آخر تحديث:
                <?= htmlspecialchars(
                    $dashboardUpdatedAt,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </div>


            <form
                method="get"
                class="year-form"
            >

                <label for="year">
                    السنة
                </label>

                <select
                    id="year"
                    name="year"
                    
                >

                    <?php
                    for (
                        $y = (int)date('Y');
                        $y >= 2020;
                        $y--
                    ):
                    ?>

                        <option
                            value="<?= $y ?>"
                            <?= $year === $y ? 'selected' : '' ?>
                        >
                            <?= $y ?>
                        </option>

                    <?php endfor; ?>

                </select>

            </form>

        </div>

    </section>


    <!-- =====================================
         KPI
    ====================================== -->

    <section class="kpi-grid">

        <?php if ($roleCode === 'REGISTRATION_DEPARTMENT'): ?>

            <article class="kpi-card">
                <div class="kpi-icon">♞</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي الخيول</span>
                    <strong class="kpi-value"><?= number_format($totalHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">
    <span class="extracted-style-1">
        ♞
        <span class="extracted-style-2">×</span>
    </span>
</div>
                <div class="kpi-body">
                    <span class="kpi-label">الخيول النافقة</span>
                    <strong class="kpi-value"><?= number_format($deadHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">◎</div>
                <div class="kpi-body">
                    <span class="kpi-label">المالكون</span>
                    <strong class="kpi-value"><?= number_format($totalOwners) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">◉</div>
                <div class="kpi-body">
                    <span class="kpi-label">المولدون</span>
                    <strong class="kpi-value"><?= number_format($totalBreeders) ?></strong>
                </div>
            </article>

        <?php elseif ($roleCode === 'SAMPLES_DEPARTMENT'): ?>

            <article class="kpi-card">
                <div class="kpi-icon">♞</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي الخيول</span>
                    <strong class="kpi-value"><?= number_format($totalHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
              <div class="kpi-icon">
    <span class="extracted-style-1">
        ♞
        <span class="extracted-style-2">×</span>
    </span>
</div>
                <div class="kpi-body">
                    <span class="kpi-label">الخيول النافقة</span>
                    <strong class="kpi-value"><?= number_format($deadHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">⌁</div>
                <div class="kpi-body">
                    <span class="kpi-label">لم تُوشم بعد</span>
                    <strong class="kpi-value"><?= number_format($notTattooedYet) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">◌</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي العينات</span>
                    <strong class="kpi-value"><?= number_format($totalSamples) ?></strong>
                </div>
            </article>

        <?php elseif ($roleCode === 'EVENTS_DEPARTMENT'): ?>

            <article class="kpi-card">
                <div class="kpi-icon">♞</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي الخيول</span>
                    <strong class="kpi-value"><?= number_format($totalHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">
    <span class="extracted-style-1">
        ♞
        <span class="extracted-style-2">×</span>
    </span>
</div>
                <div class="kpi-body">
                    <span class="kpi-label">الخيول النافقة</span>
                    <strong class="kpi-value"><?= number_format($deadHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">◫</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي الفعاليات</span>
                    <strong class="kpi-value"><?= number_format($totalEvents) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">›</div>
                <div class="kpi-body">
                    <span class="kpi-label">الفعاليات القادمة</span>
                    <strong class="kpi-value"><?= number_format($upcomingEventsCount) ?></strong>
                </div>
            </article>

        <?php elseif ($roleCode === 'IMPORT_EXPORT_DEPARTMENT'): ?>

            <article class="kpi-card">
                <div class="kpi-icon">♞</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي الخيول</span>
                    <strong class="kpi-value"><?= number_format($totalHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
               <div class="kpi-icon">
    <span class="extracted-style-1">
        ♞
        <span class="extracted-style-2">×</span>
    </span>
</div>
                <div class="kpi-body">
                    <span class="kpi-label">الخيول النافقة</span>
                    <strong class="kpi-value"><?= number_format($deadHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">↓</div>
                <div class="kpi-body">
                    <span class="kpi-label">عمليات الاستيراد</span>
                    <strong class="kpi-value"><?= number_format($totalImports) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">↑</div>
                <div class="kpi-body">
                    <span class="kpi-label">عمليات التصدير</span>
                    <strong class="kpi-value"><?= number_format($totalExports) ?></strong>
                </div>
            </article>

        <?php elseif ($roleCode === 'PEDIGREE_DEPARTMENT'): ?>

            <article class="kpi-card">
                <div class="kpi-icon">♞</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي الخيول</span>
                    <strong class="kpi-value"><?= number_format($totalHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">
    <span class="extracted-style-1">
        ♞
        <span class="extracted-style-2">×</span>
    </span>
</div>
                <div class="kpi-body">
                    <span class="kpi-label">الخيول النافقة</span>
                    <strong class="kpi-value"><?= number_format($deadHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">▤</div>
                <div class="kpi-body">
                    <span class="kpi-label">طُبع لها كتاب أنساب</span>
                    <strong class="kpi-value"><?= number_format($pedigreePrintedTotal) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">□</div>
                <div class="kpi-body">
                    <span class="kpi-label">لم يُطبع لها كتاب</span>
                    <strong class="kpi-value"><?= number_format($pedigreeNotPrintedTotal) ?></strong>
                </div>
            </article>

        <?php else: ?>

            <article class="kpi-card">
                <div class="kpi-icon">♞</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي الخيول</span>
                    <strong class="kpi-value"><?= number_format($totalHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
               <div class="kpi-icon">
    <span class="extracted-style-1">
        ♞
        <span class="extracted-style-2">×</span>
    </span>
</div>
                <div class="kpi-body">
                    <span class="kpi-label">الخيول النافقة</span>
                    <strong class="kpi-value"><?= number_format($deadHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">✓</div>
                <div class="kpi-body">
                    <span class="kpi-label">الخيول الموشومة</span>
                    <strong class="kpi-value"><?= number_format($tattooedHorses) ?></strong>
                </div>
            </article>

            <article class="kpi-card">
                <div class="kpi-icon">◌</div>
                <div class="kpi-body">
                    <span class="kpi-label">إجمالي العينات</span>
                    <strong class="kpi-value"><?= number_format($totalSamples) ?></strong>
                </div>
            </article>

        <?php endif; ?>

    </section>

    <!-- =====================================
         مهام اليوم
    ====================================== -->

    <section class="tasks-panel">

        <div class="tasks-head">
            <div>
                <span class="tasks-eyebrow">متابعة العمل</span>
                <h2>مهام تحتاج انتباهك</h2>
                <p>يتم تحديثها تلقائياً من البيانات الموجودة في النظام.</p>
            </div>

            <div class="tasks-summary">
                <?= number_format(
                    array_sum(
                        array_map(
                            static fn($task) => (int)$task['count'],
                            $tasks
                        )
                    )
                ) ?>
                <span>عنصر للمتابعة</span>
            </div>
        </div>

        <div class="tasks-grid">

            <?php foreach ($tasks as $task): ?>

                <article class="task-card task-<?= htmlspecialchars($task['level'], ENT_QUOTES, 'UTF-8') ?>">

                    <div class="task-icon">
                        <?= htmlspecialchars($task['icon'], ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="task-content">
                        <div class="task-title-row">
                            <h3>
                                <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <strong class="task-count">
                                <?= number_format((int)$task['count']) ?>
                            </strong>
                        </div>

                        <p>
                            <?= htmlspecialchars($task['desc'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>



    <!-- =====================================
         MAIN ANALYTICS
    ====================================== -->

    <section class="calm-overview-grid">

        <article class="panel compact-panel">
            <div class="panel-head">
                <h2>توزيع الجنس</h2>
            </div>
            <div class="panel-body">
                <div class="chart-box small-chart">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
        </article>

        <article class="panel compact-panel">
            <div class="panel-head">
                <h2>الفئات العمرية</h2>
            </div>
            <div class="panel-body">
                <div class="chart-box small-chart">
                    <canvas id="ageChart"></canvas>
                </div>
            </div>
        </article>

    </section>


    <section class="panel geography-panel">

        <div class="panel-head geography-head">
            <div>
                <h2>توزيع الخيول حسب المحافظات</h2>
                <!--<p>مرّر المؤشر فوق نقطة المحافظة لعرض العدد والذكور والإناث.</p>-->
            </div>
        </div>

        <div class="geography-body">

            <div class="map-wrap" id="syriaMapStage">

                <svg
                    class="syria-map"
                    viewBox="0 0 900 650"
                    preserveAspectRatio="xMidYMid meet"
                    aria-label="خريطة سوريا"
                >
                    <path
                        class="syria-country"
                        d="M73.56,559.87 L71.38,559.09 L86.82,541.77 L85.08,495.15 L113.02,432.8 L175.13,389.87 L156.5,345.21 L105.27,339.41 L94.64,252.27 L122.51,205.4 L153.01,180.45 L183.51,155.5 L189.68,91.96 L226.95,114.11 L352.34,82.43 L412.95,103.88 L506.65,103.52 L637.7,60.79 L699.07,62.71 L828.62,45.0 L770.25,116.07 L707.91,144.21 L718.65,227.4 L675.62,365.09 L423.48,483.62 L200.45,605.0 L73.56,559.87 Z"
                    />
                    <g id="governoratePoints"></g>
                </svg>

                <div
                    class="map-tooltip"
                    id="syriaMapTooltip"
                ></div>

            </div>

            <?php if ($roleCode !== 'EVENTS_DEPARTMENT'): ?>

                <div class="top-governorates-strip">

                    <?php foreach ($topGovernorates as $index => $gov): ?>

                        <div class="gov-rank-item">
                            <span class="gov-rank-number"><?= $index + 1 ?></span>

                            <div class="gov-rank-info">
                                <strong>
                                    <?= htmlspecialchars(
                                        (string)$gov['name_ar'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>
                                <span>
                                    <?= number_format((int)$gov['total']) ?> خيل
                                </span>
                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="events-compact-list">

                    <?php foreach (array_slice($eventsList, 0, 5) as $event): ?>

                        <div class="event-compact-row">

                            <div>
                                <strong>
                                    <?= htmlspecialchars(
                                        (string)$event['event_name'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>

                                <?php if (!empty($event['location'])): ?>
                                    <small>
                                        <?= htmlspecialchars(
                                            (string)$event['location'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <div class="event-compact-date">
                                <span>
                                    <?= htmlspecialchars(
                                        dashboardDateAr($event['start_date'] ?? null),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                                <span class="date-arrow">←</span>

                                <span>
                                    <?= htmlspecialchars(
                                        dashboardDateAr($event['end_date'] ?? null),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>
                            </div>

                        </div>

                    <?php endforeach; ?>

                    <?php if (!$eventsList): ?>
                        <div class="empty-events">لا توجد فعاليات حالياً.</div>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <section class="panel main-trend-panel">

        <div class="panel-head">

            <?php if ($roleCode === 'SAMPLES_DEPARTMENT'): ?>
                <h2>حالة العينات</h2>

            <?php elseif ($roleCode === 'EVENTS_DEPARTMENT'): ?>
                <h2>الفعاليات حسب الشهر</h2>

            <?php elseif ($roleCode === 'IMPORT_EXPORT_DEPARTMENT'): ?>
                <h2>الاستيراد والتصدير حسب الشهر</h2>

            <?php elseif ($roleCode === 'PEDIGREE_DEPARTMENT'): ?>
                <h2>الخيول المعتمدة في كتب الأنساب</h2>

            <?php elseif ($roleCode === 'ADMIN'): ?>
                <h2>الملخص الشهري لجميع الدوائر</h2>

            <?php else: ?>
                <h2>عدد الخيول في نهاية كل شهر</h2>
            <?php endif; ?>

        </div>

        <div class="panel-body">
            <div class="large-chart">

                <?php if ($roleCode === 'SAMPLES_DEPARTMENT'): ?>
                    <canvas id="samplesChart"></canvas>

                <?php elseif ($roleCode === 'EVENTS_DEPARTMENT'): ?>
                    <canvas id="eventsChart"></canvas>

                <?php elseif ($roleCode === 'IMPORT_EXPORT_DEPARTMENT'): ?>
                    <canvas id="importExportChart"></canvas>

                <?php elseif ($roleCode === 'PEDIGREE_DEPARTMENT'): ?>
                    <canvas id="pedigreeChart"></canvas>

                <?php elseif ($roleCode === 'ADMIN'): ?>
                    <canvas id="adminMonthlyChart"></canvas>

                <?php else: ?>
                    <canvas id="horsesMonthlyChart"></canvas>
                <?php endif; ?>

            </div>
        </div>

    </section>

</div>

</main>

</div>


<div hidden id="dashboard-data" data-v0="<?= htmlspecialchars((string)(json_encode(
    $monthLabels,
    JSON_UNESCAPED_UNICODE
    | JSON_UNESCAPED_SLASHES
)), ENT_QUOTES, 'UTF-8') ?>" data-v1="<?= htmlspecialchars((string)(json_encode(
    $governorateHorseStats,
    JSON_UNESCAPED_UNICODE
    | JSON_UNESCAPED_SLASHES
    | JSON_NUMERIC_CHECK
)), ENT_QUOTES, 'UTF-8') ?>" data-v2="<?= htmlspecialchars((string)($maleHorses), ENT_QUOTES, 'UTF-8') ?>" data-v3="<?= htmlspecialchars((string)($femaleHorses), ENT_QUOTES, 'UTF-8') ?>" data-v4="<?= htmlspecialchars((string)((int)$horseAgeGroups['foal']), ENT_QUOTES, 'UTF-8') ?>" data-v5="<?= htmlspecialchars((string)((int)$horseAgeGroups['yearling']), ENT_QUOTES, 'UTF-8') ?>" data-v6="<?= htmlspecialchars((string)((int)$horseAgeGroups['young']), ENT_QUOTES, 'UTF-8') ?>" data-v7="<?= htmlspecialchars((string)((int)$horseAgeGroups['adult']), ENT_QUOTES, 'UTF-8') ?>" data-v8="<?= htmlspecialchars((string)(js($horsesEndOfMonth)), ENT_QUOTES, 'UTF-8') ?>" data-v9="<?= htmlspecialchars((string)($totalSamples), ENT_QUOTES, 'UTF-8') ?>" data-v10="<?= htmlspecialchars((string)($matchedSamples), ENT_QUOTES, 'UTF-8') ?>" data-v11="<?= htmlspecialchars((string)($excludedSamples), ENT_QUOTES, 'UTF-8') ?>" data-v12="<?= htmlspecialchars((string)($underTestSamples), ENT_QUOTES, 'UTF-8') ?>" data-v13="<?= htmlspecialchars((string)($totalOwners), ENT_QUOTES, 'UTF-8') ?>" data-v14="<?= htmlspecialchars((string)($totalBreeders), ENT_QUOTES, 'UTF-8') ?>" data-v15="<?= htmlspecialchars((string)(js($eventsMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v16="<?= htmlspecialchars((string)(js($importMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v17="<?= htmlspecialchars((string)(js($exportMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v18="<?= htmlspecialchars((string)(js($pedigreePrintedMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v19="<?= htmlspecialchars((string)(js($horsesMonthlyAdded)), ENT_QUOTES, 'UTF-8') ?>" data-v20="<?= htmlspecialchars((string)(js($samplesMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v21="<?= htmlspecialchars((string)(js($ownersMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v22="<?= htmlspecialchars((string)(js($breedersMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v23="<?= htmlspecialchars((string)(js($eventsMonthly)), ENT_QUOTES, 'UTF-8') ?>" data-v24="<?= htmlspecialchars((string)(js($monthlyOperations)), ENT_QUOTES, 'UTF-8') ?>" data-v25="<?= htmlspecialchars((string)(js($pedigreePrintedMonthly)), ENT_QUOTES, 'UTF-8') ?>"></div>
<script src="<?= BASE_URL ?>/js/dashboard.js"></script>
</body>
</html>