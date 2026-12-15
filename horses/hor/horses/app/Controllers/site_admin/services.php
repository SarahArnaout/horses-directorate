<?php

declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

$activePage = 'website-services';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        verifyWebsiteAdminCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $action = (string) ($_POST['action'] ?? '');

        if ($id <= 0)
            throw new RuntimeException('الخدمة غير صحيحة.');

        if(!in_array($action,['delete','toggle'],true))throw new RuntimeException('الإجراء غير صالح.');
        $pdo->beginTransaction();
        $contentAudit=new \Horses\Services\ContentAuditService($pdo);
        $oldContent=$contentAudit->snapshot('services',$id);

        if ($action === 'delete') {

            $stmt = $pdo->prepare(
                'DELETE FROM services WHERE id=?'
            );

            $stmt->execute([$id]);

            $message = 'تم حذف الخدمة.';

        } elseif ($action === 'toggle') {

            $stmt = $pdo->prepare(
                "UPDATE services SET status=IF(status='PUBLISHED','DRAFT','PUBLISHED'), updated_by=? WHERE id=?"
            );

            $stmt->execute([
                (int) $currentUser['id'],
                $id
            ]);

            $message = 'تم تحديث حالة النشر.';
        }

        $contentAudit->record('services',$id,(int)$currentUser['id'],$oldContent,$action==='delete'?null:$contentAudit->snapshot('services',$id));
        $pdo->commit();
    } catch (Throwable $e) {
        if($pdo->inTransaction())$pdo->rollBack();

        $error = \Horses\Services\OperationalRules::publicError($e);
    }
}

$services = $pdo->query(
    "SELECT id,title,slug,status,sort_order,updated_at FROM services ORDER BY sort_order,id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
require dirname(__DIR__,2) . '/Views/site_admin/services.php';
