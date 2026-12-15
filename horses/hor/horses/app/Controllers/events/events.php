<?php
declare(strict_types=1);
require (dirname(__DIR__,3) . '/events') . '/../includes/auth_check.php';
requireRole(['ADMIN','EVENTS_DEPARTMENT']);
require (dirname(__DIR__,3) . '/events') . '/../db.php';

$activePage='events';

function e(?string $v): string {
    return htmlspecialchars($v ?? '',ENT_QUOTES,'UTF-8');
}

$search=trim((string)($_GET['search']??''));
$type=trim((string)($_GET['type']??''));
$dateFrom=trim((string)($_GET['date_from']??''));
$dateTo=trim((string)($_GET['date_to']??''));

$where=[];$params=[];

if($search!==''){
    $where[]="(ev.arabic_name LIKE ? OR ev.english_name LIKE ? OR ev.location LIKE ?)";
    $like='%'.$search.'%';
    array_push($params,$like,$like,$like);
}
if($type!==''){
    $where[]="ev.event_type=?";
    $params[]=$type;
}
if($dateFrom!==''){
    $where[]="ev.start_date>=?";
    $params[]=$dateFrom;
}
if($dateTo!==''){
    $where[]="ev.start_date<=?";
    $params[]=$dateTo;
}

$whereSql=$where?' WHERE '.implode(' AND ',$where):'';

$perPage=10;
$page=max(1,(int)($_GET['page']??1));

$count=$pdo->prepare("SELECT COUNT(*) FROM events ev $whereSql");
$count->execute($params);
$total=(int)$count->fetchColumn();

$totalPages=max(1,(int)ceil($total/$perPage));
if($page>$totalPages)$page=$totalPages;
$offset=($page-1)*$perPage;

$stmt=$pdo->prepare("
SELECT
    ev.*,
    u.full_name AS created_by_name,
    (
        SELECT COUNT(*)
        FROM event_horses eh
        WHERE eh.event_id=ev.id
    ) AS horses_count
FROM events ev
LEFT JOIN users u ON u.id=ev.created_by
$whereSql
ORDER BY ev.start_date DESC,ev.id DESC
LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$rows=$stmt->fetchAll();

$types=$pdo->query("
SELECT DISTINCT event_type
FROM events
WHERE event_type IS NOT NULL AND event_type<>''
ORDER BY event_type
")->fetchAll(PDO::FETCH_COLUMN);

function pageUrl(int $p):string{
    $q=$_GET;$q['page']=$p;
    return BASE_URL.'/events/events.php?'.http_build_query($q);
}

$from=$total?($offset+1):0;
$to=min($offset+$perPage,$total);
require dirname(__DIR__,2) . '/Views/events/events.php';
