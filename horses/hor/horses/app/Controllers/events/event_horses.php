<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/events') . '/../includes/auth_check.php';
requireRole(['ADMIN','EVENTS_DEPARTMENT']);
require (dirname(__DIR__,3) . '/events') . '/../db.php';

$activePage='event-horses';

function e(?string $v):string{
    return htmlspecialchars($v??'',ENT_QUOTES,'UTF-8');
}

$eventId=(int)($_GET['event_id']??0);
$dateFrom=trim((string)($_GET['date_from']??''));
$dateTo=trim((string)($_GET['date_to']??''));

$where=[];$params=[];

require_once (dirname(__DIR__,3) . '/events') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'events';
horseSearchApply($horseSearchMode, $where, $params);

if($eventId>0){
    $where[]='ev.id=?';
    $params[]=$eventId;
}

if($dateFrom!==''){
    $where[]='ev.start_date>=?';
    $params[]=$dateFrom;
}

if($dateTo!==''){
    $where[]='ev.start_date<=?';
    $params[]=$dateTo;
}

$whereSql=$where?' WHERE '.implode(' AND ',$where):'';

$perPage=10;
$page=max(1,(int)($_GET['page']??1));

$count=$pdo->prepare("
SELECT COUNT(*)
FROM event_horses eh
INNER JOIN events ev ON ev.id=eh.event_id
INNER JOIN horses h ON h.id=eh.horse_id
$whereSql
");
$count->execute($params);

$total=(int)$count->fetchColumn();
$totalPages=max(1,(int)ceil($total/$perPage));

if($page>$totalPages)$page=$totalPages;

$offset=($page-1)*$perPage;

$stmt=$pdo->prepare("
SELECT
    eh.id,

    ev.id AS event_id,
    ev.arabic_name AS event_name,
    ev.english_name AS event_name_en,
    ev.event_type,
    ev.location,
    ev.start_date,
    ev.end_date,

    h.id AS horse_id,
    h.arabic_name AS horse_name,
    h.english_name AS horse_name_en,
    h.tattoo_number,
    h.gender,
    h.birth_date,
    h.color,
    h.horse_type,
    h.ueln,

    g.name_ar AS governorate_name,
    o.arabic_name AS owner_name,
    b.arabic_name AS breeder_name,
    ha.arabic_name AS halter_name

FROM event_horses eh

INNER JOIN events ev
    ON ev.id=eh.event_id

INNER JOIN horses h
    ON h.id=eh.horse_id

LEFT JOIN governorates g
    ON g.id=h.governorate_id

LEFT JOIN owners o
    ON o.id=h.current_owner_id

LEFT JOIN breeders b
    ON b.id=h.breeder_id

LEFT JOIN halters ha
    ON ha.id=h.halter_id

$whereSql

ORDER BY ev.start_date DESC,eh.id DESC

LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$rows=$stmt->fetchAll();

$events=$pdo->query("
SELECT id,arabic_name,start_date
FROM events
ORDER BY start_date DESC,id DESC
")->fetchAll();

function pageUrl(int $p):string{
    $q=$_GET;
    $q['page']=$p;

    return BASE_URL
        .'/events/event_horses.php?'
        .http_build_query($q);
}

$from=$total?($offset+1):0;
$to=min($offset+$perPage,$total);
require dirname(__DIR__,2) . '/Views/events/event_horses.php';
