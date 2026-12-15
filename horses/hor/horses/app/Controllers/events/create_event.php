<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/events') . '/../includes/auth_check.php';
requireRole(['ADMIN','EVENTS_DEPARTMENT']);
require (dirname(__DIR__,3) . '/events') . '/../db.php';

$activePage='event-create';

function e(?string $v):string{
    return htmlspecialchars($v??'',ENT_QUOTES,'UTF-8');
}

if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token']=bin2hex(random_bytes(32));
}

$message=$_SESSION['event_message']??null;
$messageType=$_SESSION['event_message_type']??'success';
unset($_SESSION['event_message'],$_SESSION['event_message_type']);

/* AJAX SEARCH: لا يتم تحميل كل الخيول دفعة واحدة */
if (($_GET['ajax_horses'] ?? '') === '1') {
    header('Content-Type: application/json; charset=UTF-8');

    $q = trim((string)($_GET['q'] ?? ''));

    if (mb_strlen($q) < 2) {
        echo json_encode(['ok'=>true,'horses'=>[]], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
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
            h.gender,
            h.birth_date
        FROM horses h
        WHERE
            h.arabic_name LIKE ?
            OR h.english_name LIKE ?
            OR h.tattoo_number LIKE ?
        ORDER BY
            CASE
                WHEN h.arabic_name = ? THEN 0
                WHEN h.english_name = ? THEN 0
                WHEN h.tattoo_number = ? THEN 0
                WHEN h.arabic_name LIKE ? THEN 1
                WHEN h.english_name LIKE ? THEN 1
                WHEN h.tattoo_number LIKE ? THEN 1
                ELSE 2
            END,
            h.id DESC
        LIMIT 50
    ");

    $stmt->execute([
        $like,$like,$like,
        $q,$q,$q,
        $starts,$starts,$starts
    ]);

    echo json_encode(
        ['ok'=>true,'horses'=>$stmt->fetchAll()],
        JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES
    );
    exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        if(
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token']??'')
            )
        ){
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $arabicName=trim((string)($_POST['arabic_name']??''));
        $englishName=trim((string)($_POST['english_name']??''));
        $eventType=trim((string)($_POST['event_type']??''));
        $location=trim((string)($_POST['location']??''));
        $startDate=trim((string)($_POST['start_date']??''));
        $endDate=trim((string)($_POST['end_date']??''));
        $notes=trim((string)($_POST['notes']??''));

        $horseIds=\Horses\Services\OperationalRules::ids($_POST['horse_ids']??[]);
        \Horses\Services\OperationalRules::eventDates($startDate,$endDate);

        if($arabicName===''){
            throw new RuntimeException('اسم الفعالية العربي مطلوب.');
        }

        if($startDate===''){
            throw new RuntimeException('تاريخ بداية الفعالية مطلوب.');
        }

        if($endDate!=='' && $endDate<$startDate){
            throw new RuntimeException('تاريخ النهاية لا يمكن أن يكون قبل تاريخ البداية.');
        }

        if(!$horseIds){
            throw new RuntimeException('يجب اختيار خيل واحد على الأقل.');
        }

        $placeholders=implode(',',array_fill(0,count($horseIds),'?'));

        $check=$pdo->prepare("
            SELECT COUNT(*)
            FROM horses
            WHERE id IN ($placeholders)
        ");
        $check->execute($horseIds);

        if((int)$check->fetchColumn()!==count($horseIds)){
            throw new RuntimeException('يوجد خيل غير صالح ضمن الاختيار.');
        }

        $pdo->beginTransaction();

        $stmt=$pdo->prepare("
            INSERT INTO events
            (
                arabic_name,
                english_name,
                event_type,
                location,
                start_date,
                end_date,
                notes,
                created_by
            )
            VALUES(?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $arabicName,
            $englishName!==''?$englishName:null,
            $eventType!==''?$eventType:null,
            $location!==''?$location:null,
            $startDate,
            $endDate!==''?$endDate:null,
            $notes!==''?$notes:null,
            $currentUser['id']??null
        ]);

        $eventId=(int)$pdo->lastInsertId();

        $item=$pdo->prepare("
            INSERT INTO event_horses(event_id,horse_id)
            VALUES(?,?)
        ");

        foreach($horseIds as $horseId){
            $item->execute([$eventId,$horseId]);
        }

        $audit=$pdo->prepare("INSERT INTO audit_logs(user_id,action,entity_type,entity_id,new_values,ip_address,user_agent) VALUES(?,'CREATE_EVENT','EVENT',?,?,?,?)");
        $audit->execute([$currentUser['id'],$eventId,json_encode(['arabic_name'=>$arabicName,'start_date'=>$startDate,'horse_ids'=>$horseIds],JSON_UNESCAPED_UNICODE),$_SERVER['REMOTE_ADDR']??null,substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,500)]);

        $pdo->commit();

        $_SESSION['event_message']='تمت إضافة الفعالية بنجاح.';
        $_SESSION['event_message_type']='success';

        header('Location: '.BASE_URL.'/events/create_event.php',true,303);
        exit;

    }catch(Throwable $ex){

        if($pdo->inTransaction()){
            $pdo->rollBack();
        }

        $_SESSION['event_message']=\Horses\Services\OperationalRules::publicError($ex);
        $_SESSION['event_message_type']='error';

        header('Location: '.BASE_URL.'/events/create_event.php',true,303);
        exit;
    }
}
require dirname(__DIR__,2) . '/Views/events/create_event.php';
