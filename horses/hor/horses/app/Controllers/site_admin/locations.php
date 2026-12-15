<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

$activePage = 'website-locations';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyWebsiteAdminCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $action = (string)($_POST['action'] ?? '');

        if ($id <= 0) {
            throw new RuntimeException('المكان المحدد غير صحيح.');
        }

        if(!in_array($action,['delete','toggle'],true))throw new RuntimeException('الإجراء غير صالح.');
        $pdo->beginTransaction();
        $contentAudit=new \Horses\Services\ContentAuditService($pdo);
        $oldContent=$contentAudit->snapshot('directorate_locations',$id);

        if ($action === 'delete') {
            $stmt = $pdo->prepare("
                DELETE FROM directorate_locations
                WHERE id = ?
            ");
            $stmt->execute([$id]);

            $message = 'تم حذف المكان بنجاح.';
        } elseif ($action === 'toggle') {
            $stmt = $pdo->prepare("
                UPDATE directorate_locations
                SET
                    status = IF(status = 'PUBLISHED', 'DRAFT', 'PUBLISHED'),
                    updated_by = ?
                WHERE id = ?
            ");

            $stmt->execute([
                (int)$currentUser['id'],
                $id,
            ]);

            $message = 'تم تحديث حالة النشر.';
        }
        $contentAudit->record('directorate_locations',$id,(int)$currentUser['id'],$oldContent,$action==='delete'?null:$contentAudit->snapshot('directorate_locations',$id));
        $pdo->commit();
    } catch (Throwable $e) {
        if($pdo->inTransaction())$pdo->rollBack();
        $error = \Horses\Services\OperationalRules::publicError($e);
    }
}

$stmt = $pdo->query("
    SELECT
        dl.id,
        dl.place_name,
        dl.supervisor_name,
        dl.phone,
        dl.status,
        dl.sort_order,
        dl.updated_at,
        g.name_ar AS governorate_name
    FROM directorate_locations dl
    INNER JOIN governorates g
        ON g.id = dl.governorate_id
    ORDER BY
        dl.sort_order ASC,
        g.name_ar ASC,
        dl.id DESC
");

$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
require dirname(__DIR__,2) . '/Views/site_admin/locations.php';
