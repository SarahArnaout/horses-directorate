
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >

    <title>مركز الموافقات الإدارية</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="stylesheet" href="css/approvals.css">

    <script src="js/admin.js" defer></script>

</head>

<body>

    <div class="approval-layout">

        <?php require $sidebarFile; ?>

        <main class="approval-main">

            <div class="approval-shell">

                <section class="approval-top">

                    <div class="approval-title">

                        <div class="approval-icon">✓</div>

                        <div>
                            <h1>مركز الموافقات الإدارية</h1>

                            <p>مراجعة واعتماد الإجراءات المهمة الواردة من دوائر النظام.</p>
                        </div>

                    </div>

                    <div class="approval-summary">

                        <?= $counts['PENDING'] ?>

                        <span>بانتظار الموافقة</span>

                    </div>

                </section>

                <?php if ($msg): ?>

                    <div class="approval-flash"><?= e($msg) ?></div>

                <?php endif; ?>

                <?php if ($err): ?>

                    <div class="approval-flash error"><?= e($err) ?></div>

                <?php endif; ?>

                <nav class="approval-tabs">

                    <a
                        class="<?= $status === 'PENDING' ? 'active' : '' ?>"
                        href="?status=PENDING"
                    >بانتظار الموافقة <span class="count"><?= $counts['PENDING'] ?></span></a>

                    <a
                        class="<?= $status === 'APPROVED' ? 'active' : '' ?>"
                        href="?status=APPROVED"
                    >تمت الموافقة <span class="count"><?= $counts['APPROVED'] ?></span></a>

                    <a
                        class="<?= $status === 'REJECTED' ? 'active' : '' ?>"
                        href="?status=REJECTED"
                    >مرفوضة <span class="count"><?= $counts['REJECTED'] ?></span></a>

                    <a
                        class="<?= $status === 'ALL' ? 'active' : '' ?>"
                        href="?status=ALL"
                    >الكل</a>

                </nav>

                <section class="approval-panel">

                    <div class="approval-panel-head">

                        <div>الإجراء</div>
                        <div>تم بواسطة</div>
                        <div>الحالة</div>

                    </div>

                    <?php foreach ($rows as $r): ?>

                        <article class="approval-request">

                            <div class="approval-row">

                                <div class="approval-action"><?= e(approvalActionLabel($r['action_code'])) ?></div>

                                <div class="approval-user"><?= e($r['requester'] ?: '—') ?></div>

                                <div>

                                    <?php if ($r['status'] === 'PENDING'): ?>

                                        <span class="approval-status">بانتظار الموافقة</span>

                                    <?php elseif ($r['status'] === 'APPROVED'): ?>

                                        <span class="approval-status approved">تمت الموافقة</span>

                                    <?php else: ?>

                                        <span class="approval-status rejected">مرفوض</span>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <?php if ($r['status'] === 'PENDING'): ?>

                                <?php

                                $proposed = json_decode(
                                    (string) $r['new_values'],
                                    true
                                );

                                $staged = in_array(
                                    $proposed['_workflow'] ?? null,
                                    [
                                        'staged_lab_v1',
                                        'staged_parent_v1',
                                        'staged_ownership_v1'
                                    ],
                                    true
                                );

                                ?>

                                <details>

                                    <summary>تفاصيل الإجراء (قبل / بعد)</summary>

                                    <p><?= $staged
                                        ? 'تعديل مؤجل حتى الموافقة.'
                                        : 'إجراء قديم أو غير مرحّل؛ القرار هنا يوثق المراجعة ولا يرجع البيانات تلقائياً.'
                                    ?></p>

                                    <pre
                                        style="white-space:pre-wrap;overflow-wrap:anywhere"
                                        dir="auto"
                                    ><?= e($r['old_values']) ?></pre>

                                    <pre
                                        style="white-space:pre-wrap;overflow-wrap:anywhere"
                                        dir="auto"
                                    ><?= e($r['new_values']) ?></pre>

                                    <?php if ($staged && !empty($proposed['lab_result_pdf'])): ?>

                                        <a
                                            href="<?= e(
                                                BASE_URL .
                                                '/document?path=' .
                                                rawurlencode($proposed['lab_result_pdf'])
                                            ) ?>"
                                        >تحميل الوثيقة المقترحة</a>

                                    <?php endif; ?>

                                    <?php if ($staged && !empty($proposed['procedure_image'])): ?>

                                        <a
                                            href="<?= e(
                                                BASE_URL .
                                                '/document?path=' .
                                                rawurlencode($proposed['procedure_image'])
                                            ) ?>"
                                        >عرض وثيقة نقل الملكية المقترحة</a>

                                    <?php endif; ?>

                                </details>

                                <form method="post" class="approval-actions">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($_SESSION['csrf_token']) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= e($r['id']) ?>"
                                    >

                                    <textarea
                                        name="admin_note"
                                        placeholder="ملاحظة المدير (اختياري)"
                                    ></textarea>

                                    <button
                                        class="approval-btn approve"
                                        name="decision"
                                        value="APPROVED"
                                    >موافقة</button>

                                    <button
                                        class="approval-btn reject"
                                        name="decision"
                                        value="REJECTED"
                                        data-confirm="تأكيد رفض الإجراء؟"
                                    >رفض</button>

                                </form>

                            <?php else: ?>

                                <div class="approval-reviewed">
                                    تمت المراجعة بواسطة <?= e($r['reviewer'] ?: '—') ?><?= $r['admin_note'] ? ' • ' . e($r['admin_note']) : '' ?>
                                </div>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                    <?php if (!$rows): ?>

                        <div class="approval-empty">لا توجد طلبات ضمن هذا التصنيف.</div>

                    <?php endif; ?>

                </section>

            </div>

        </main>

    </div>

</body>

</html>
