<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/parties') . '/../includes/auth_check.php';
requireRole(['ADMIN','IMPORT_EXPORT_DEPARTMENT']);
require (dirname(__DIR__,3) . '/parties') . '/../db.php';

$activePage = 'party-create';

function e(?string $v): string {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['ie_operation_message'] ?? null;
$messageType = $_SESSION['ie_operation_message_type'] ?? 'success';
unset($_SESSION['ie_operation_message'], $_SESSION['ie_operation_message_type']);

$countries = [
    'SY'=>'سوريا','JO'=>'الأردن','LB'=>'لبنان','IQ'=>'العراق','SA'=>'السعودية','AE'=>'الإمارات',
    'QA'=>'قطر','KW'=>'الكويت','BH'=>'البحرين','OM'=>'عمان','EG'=>'مصر','TR'=>'تركيا',
    'DE'=>'ألمانيا','FR'=>'فرنسا','GB'=>'بريطانيا','IT'=>'إيطاليا','ES'=>'إسبانيا',
    'NL'=>'هولندا','BE'=>'بلجيكا','AT'=>'النمسا','CH'=>'سويسرا','SE'=>'السويد',
    'US'=>'الولايات المتحدة','CA'=>'كندا','AU'=>'أستراليا'
];

$parties = $pdo->query("
    SELECT id, party_type, arabic_name, english_name
    FROM import_export_parties
    ORDER BY arabic_name
")->fetchAll();

/* =========================================================
   AJAX HORSE SEARCH
   بدل تحميل آلاف الخيول دفعة واحدة، نبحث من قاعدة البيانات
   ونرجع أول 50 نتيجة فقط.
========================================================= */

if (($_GET['ajax_horses'] ?? '') === '1') {

    header('Content-Type: application/json; charset=UTF-8');

    $q = trim((string)($_GET['q'] ?? ''));

    if (mb_strlen($q) < 2) {

        echo json_encode(
            [
                'ok' => true,
                'horses' => []
            ],
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
        );

        exit;
    }

    $like = '%' . $q . '%';
    $starts = $q . '%';

    $stmt = $pdo->prepare("
        SELECT
            h.id,
            h.arabic_name,
            h.english_name,
            h.tattoo_number,
            s.sample_number

        FROM horses h

        LEFT JOIN samples s
            ON s.id = h.current_sample_id

        WHERE
            h.arabic_name LIKE ?
            OR h.english_name LIKE ?
            OR h.tattoo_number LIKE ?
            OR s.sample_number LIKE ?

        ORDER BY
            CASE
                WHEN h.arabic_name = ? THEN 0
                WHEN h.english_name = ? THEN 0
                WHEN h.tattoo_number = ? THEN 0
                WHEN s.sample_number = ? THEN 0

                WHEN h.arabic_name LIKE ? THEN 1
                WHEN h.english_name LIKE ? THEN 1
                WHEN h.tattoo_number LIKE ? THEN 1
                WHEN s.sample_number LIKE ? THEN 1

                ELSE 2
            END,
            h.id DESC

        LIMIT 50
    ");

    $stmt->execute([
        $like,
        $like,
        $like,
        $like,

        $q,
        $q,
        $q,
        $q,

        $starts,
        $starts,
        $starts,
        $starts
    ]);

    echo json_encode(
        [
            'ok' => true,
            'horses' => $stmt->fetchAll()
        ],
        JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
    );

    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $operationType = (string)($_POST['operation_type'] ?? '');
        $partyId = (int)($_POST['party_id'] ?? 0);
        $counterpartyName = trim((string)($_POST['counterparty_name'] ?? ''));
        $countryCode = trim((string)($_POST['country_code'] ?? ''));
        $operationDate = trim((string)($_POST['operation_date'] ?? ''));
        $notes = trim((string)($_POST['notes'] ?? ''));
        $horseIds = \Horses\Services\OperationalRules::ids($_POST['horse_ids'] ?? []);

        if (!in_array($operationType, ['IMPORT','EXPORT'], true)) {
            throw new RuntimeException('يجب اختيار نوع العملية.');
        }

        if ($partyId <= 0) {
            throw new RuntimeException('يجب اختيار المستورد / المصدر.');
        }

        if ($counterpartyName === '') {
            throw new RuntimeException('اسم الطرف الخارجي مطلوب.');
        }

        if (!isset($countries[$countryCode])) {
            throw new RuntimeException('يجب اختيار البلد.');
        }

        if (!\Horses\Services\OperationalRules::date($operationDate)) {
            throw new RuntimeException('تاريخ العملية مطلوب.');
        }

        if (!$horseIds) {
            throw new RuntimeException('يجب اختيار خيل واحد على الأقل.');
        }

        $pdo->beginTransaction();
        $partyStmt = $pdo->prepare("
            SELECT party_type
            FROM import_export_parties
            WHERE id = ?
            LIMIT 1 FOR UPDATE
        ");
        $partyStmt->execute([$partyId]);
        $party = $partyStmt->fetch();

        if (!$party) {
            throw new RuntimeException('المستورد / المصدر غير موجود.');
        }

        $expectedType = $operationType === 'IMPORT' ? 'IMPORTER' : 'EXPORTER';

        if ($party['party_type'] !== $expectedType) {
            throw new RuntimeException(
                $operationType === 'IMPORT'
                    ? 'في عملية الاستيراد يجب اختيار مستورد.'
                    : 'في عملية التصدير يجب اختيار مصدر.'
            );
        }

        $placeholders = implode(',', array_fill(0, count($horseIds), '?'));
        $horseCheck = $pdo->prepare("SELECT COUNT(*) FROM horses WHERE id IN ($placeholders)");
        $horseCheck->execute($horseIds);

        if ((int)$horseCheck->fetchColumn() !== count($horseIds)) {
            throw new RuntimeException('يوجد خيل غير صالح ضمن الاختيار.');
        }

        $stmt = $pdo->prepare("
            INSERT INTO import_export_operations
            (
                operation_type,
                party_id,
                counterparty_name,
                country_code,
                operation_date,
                notes,
                created_by
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $operationType,
            $partyId,
            $counterpartyName,
            $countryCode,
            $operationDate,
            $notes !== '' ? $notes : null,
            $currentUser['id'] ?? null
        ]);

        $operationId = (int)$pdo->lastInsertId();

        $itemStmt = $pdo->prepare("
            INSERT INTO import_export_operation_horses
            (operation_id, horse_id)
            VALUES (?, ?)
        ");

        foreach ($horseIds as $horseId) {
            $itemStmt->execute([$operationId, $horseId]);
        }

        $audit=$pdo->prepare("INSERT INTO audit_logs(user_id,action,entity_type,entity_id,new_values,ip_address,user_agent) VALUES(?,'CREATE_IMPORT_EXPORT_OPERATION','IMPORT_EXPORT_OPERATION',?,?,?,?)");
        $audit->execute([$currentUser['id'],$operationId,json_encode(['operation_type'=>$operationType,'party_id'=>$partyId,'operation_date'=>$operationDate,'horse_ids'=>$horseIds],JSON_UNESCAPED_UNICODE),$_SERVER['REMOTE_ADDR']??null,substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,500)]);

        $pdo->commit();

        $_SESSION['ie_operation_message'] = 'تمت إضافة العملية بنجاح.';
        $_SESSION['ie_operation_message_type'] = 'success';

        header('Location: ' . BASE_URL . '/parties/create_operation.php');
        exit;

    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['ie_operation_message'] = \Horses\Services\OperationalRules::publicError($ex);
        $_SESSION['ie_operation_message_type'] = 'error';

        header('Location: ' . BASE_URL . '/parties/create_operation.php');
        exit;
    }
}
require dirname(__DIR__,2) . '/Views/parties/create_operation.php';
