<?php

declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

$activePage = 'website-articles';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        verifyWebsiteAdminCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $action = (string) ($_POST['action'] ?? '');

        if ($id <= 0)
            throw new RuntimeException('المحتوى غير صحيح.');

        if(!in_array($action,['delete','toggle'],true))throw new RuntimeException('الإجراء غير صالح.');
        $pdo->beginTransaction();
        $contentAudit=new \Horses\Services\ContentAuditService($pdo);
        $oldContent=$contentAudit->snapshot('articles',$id);

        if ($action === 'delete') {

            $stmt = $pdo->prepare(
                'DELETE FROM articles WHERE id=?'
            );

            $stmt->execute([$id]);

            $message = 'تم حذف المحتوى.';

        } elseif ($action === 'toggle') {

            $stmt = $pdo->prepare(
                "UPDATE articles SET published_at=IF(status='DRAFT',COALESCE(published_at,NOW()),published_at), status=IF(status='PUBLISHED','DRAFT','PUBLISHED'), updated_by=? WHERE id=?"
            );

            $stmt->execute([
                (int) $currentUser['id'],
                $id
            ]);

            $message = 'تم تحديث حالة النشر.';
        }

        $contentAudit->record('articles',$id,(int)$currentUser['id'],$oldContent,$action==='delete'?null:$contentAudit->snapshot('articles',$id));
        $pdo->commit();
    } catch (Throwable $e) {
        if($pdo->inTransaction())$pdo->rollBack();

        $error = \Horses\Services\OperationalRules::publicError($e);
    }
}

$articles = $pdo->query(
    "SELECT id,type,main_title,slug,status,published_at,updated_at FROM articles ORDER BY COALESCE(published_at,created_at) DESC,id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
require dirname(__DIR__,2) . '/Views/site_admin/articles.php';
