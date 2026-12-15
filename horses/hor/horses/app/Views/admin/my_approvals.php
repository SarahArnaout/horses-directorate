
<!doctype html>
<html lang="ar" dir="rtl">

<head>
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >

    <title>موافقات الدائرة</title>

    <link
        rel="stylesheet"
        href="<?= e(BASE_URL) ?>/admin/css/my_approvals.css?v=3"
    >

</head>

<body>

    <?php include $sidebarFile; ?>

    <main class="department-approvals main">

        <h2>موافقات الدائرة</h2>

        <nav class="approval-filters">

            <?php foreach ([
                'REJECTED' => 'المرفوضة',
                'PENDING' => 'قيد المراجعة',
                'APPROVED' => 'المقبولة',
                'ALL' => 'الكل'
            ] as $key => $label): ?>

                <a
                    class="<?= $status === $key ? 'selected' : '' ?>"
                    href="?status=<?= e($key) ?>"
                ><?= e($label) ?></a>

            <?php endforeach; ?>

        </nav>

        <?php foreach ($rows as $r):

            $path = approvalCorrectionPath($r);

        ?>

            <article class="approval-card">

                <h3>#<?= (int) $r['id'] ?> — <?= e(approvalActionLabel($r['action_code'])) ?></h3>

                <strong class="<?= e($r['status']) ?>"><?= e([
                    'REJECTED' => 'مرفوض',
                    'APPROVED' => 'مقبول',
                    'PENDING' => 'قيد المراجعة'
                ][$r['status']] ?? $r['status']) ?></strong>

                <p>مقدم الطلب: <?= e($r['requester'] ?? '—') ?> | رقم السجل: <?= e($r['entity_id'] ?? '—') ?> | رقم الخيل: <?= e($r['horse_id'] ?? '—') ?></p>

                <p>تاريخ الطلب: <?= e($r['requested_at']) ?> | المراجعة: <?= e($r['reviewed_at'] ?? '—') ?></p>

                <?php if (!empty($r['horse_name'])): ?>

                    <p>اسم الخيل: <?= e($r['horse_name']) ?></p>

                <?php endif; ?>

                <?php foreach ([
                    'old_values' => 'البيانات السابقة',
                    'new_values' => 'البيانات المطلوبة'
                ] as $field => $heading):

                    $values = json_decode((string) $r[$field], true);

                    if (!is_array($values) || !$values)
                        continue;

                ?>

                    <section class="approval-details">

                        <h4><?= e($heading) ?></h4>

                        <dl>

                            <?php foreach ($values as $key => $value):

                                if (
                                    strpos((string) $key, '_') === 0 ||
                                    preg_match(
                                        '/password|token|secret|identity_image|procedure_image|lab_result_pdf/i',
                                        (string) $key
                                    )
                                )
                                    continue;

                            ?>

                                <dt><?= e([
                                    'arabic_name' => 'الاسم العربي',
                                    'english_name' => 'الاسم الإنكليزي',
                                    'owner_id' => 'رقم المالك',
                                    'stable_id' => 'رقم الإسطبل',
                                    'governorate_id' => 'رقم المحافظة',
                                    'ownership_date' => 'تاريخ الملكية',
                                    'notes' => 'الملاحظات',
                                    'sample_number' => 'رقم العينة',
                                    'parcel_number' => 'رقم الطرد',
                                    'laboratory_result' => 'نتيجة المختبر',
                                    'identity_number' => 'رقم الهوية',
                                    'phone' => 'الهاتف',
                                    'address' => 'العنوان'
                                ][$key] ?? $key) ?></dt>

                                <dd><?= e(
                                    is_array($value)
                                        ? json_encode(
                                            $value,
                                            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
                                        )
                                        : (
                                            $value === null
                                                ? '—'
                                                : (
                                                    is_bool($value)
                                                        ? ($value ? 'نعم' : 'لا')
                                                        : $value
                                                )
                                        )
                                ) ?></dd>

                            <?php endforeach; ?>

                        </dl>

                    </section>

                <?php endforeach; ?>

                <?php if ($r['status'] !== 'PENDING'): ?>

                    <p class="approval-note">ملاحظة المدير: <?= e($r['admin_note'] ?: 'لم تُسجل ملاحظة') ?></p>

                <?php endif; ?>

                <?php if (!empty($r['corrected'])): ?><p>تم تصحيح الطلب وإعادة إرساله.</p><?php endif; ?>
                <?php if ($r['status'] === 'REJECTED' && empty($r['corrected']) && $path !== null): ?>

                    <a
                        class="correction-link"
                        href="<?= e(BASE_URL . '/' . $path) ?>"
                    >فتح صفحة الإجراء للتصحيح</a>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

        <?php if (!$rows): ?>

            <p>لا توجد طلبات بهذه الحالة.</p>

        <?php endif; ?>

    </main>

</body>

</html>
