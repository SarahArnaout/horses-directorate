<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/site_admin') . '/../includes/auth_check.php';
requireRole(['WEBSITE_ADMIN']);
require (dirname(__DIR__,3) . '/site_admin') . '/../db.php';

$activePage = 'site-faqs';

function faqE(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = (string)$_SESSION['csrf_token'];

$currentUserId = (int)(
    $_SESSION['user']['id']
    ?? $_SESSION['user_id']
    ?? 0
);

$message = '';
$messageType = 'success';

$editId = max(0, (int)($_GET['edit'] ?? 0));
$editFaq = null;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $postedToken = (string)($_POST['csrf_token'] ?? '');

        if (!hash_equals($csrfToken, $postedToken)) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $action = (string)($_POST['action'] ?? '');

        if(!in_array($action,['save','toggle','delete'],true))throw new RuntimeException('الإجراء غير صالح.');
        $id=(int)($_POST['id']??0);if($id<0||($id===0&&$action!=='save'))throw new RuntimeException('السجل غير صحيح.');
        $pdo->beginTransaction();$contentAudit=new \Horses\Services\ContentAuditService($pdo);$oldContent=$contentAudit->snapshot('faqs',$id);
        if ($action === 'save') {
            $id = max(0, (int)($_POST['id'] ?? 0));
            $question = trim((string)($_POST['question'] ?? ''));
            $answer = trim((string)($_POST['answer'] ?? ''));
            $status = (string)($_POST['status'] ?? 'DRAFT');
            $sortOrder = max(0, (int)($_POST['sort_order'] ?? 0));

            if ($question === '') {
                throw new RuntimeException('السؤال مطلوب.');
            }

            if ($answer === '') {
                throw new RuntimeException('الإجابة مطلوبة.');
            }

            if (mb_strlen($question, 'UTF-8') > 500) {
                throw new RuntimeException('السؤال طويل جداً.');
            }

            if (!in_array($status, ['DRAFT', 'PUBLISHED'], true)) {
                $status = 'DRAFT';
            }

            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE faqs
                    SET
                        question = ?,
                        answer = ?,
                        status = ?,
                        sort_order = ?,
                        updated_by = ?,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $stmt->execute([
                    $question,
                    $answer,
                    $status,
                    $sortOrder,
                    $currentUserId ?: null,
                    $id
                ]);

                $message = 'تم تعديل السؤال بنجاح.';
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO faqs
                    (
                        question,
                        answer,
                        status,
                        sort_order,
                        created_by,
                        updated_by
                    )
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $question,
                    $answer,
                    $status,
                    $sortOrder,
                    $currentUserId ?: null,
                    $currentUserId ?: null
                ]);

                $id=(int)$pdo->lastInsertId();
                $message = 'تمت إضافة السؤال بنجاح.';
            }

            $editId = 0;
        }

        if ($action === 'toggle') {
            $id = (int)($_POST['id'] ?? 0); if($id<=0)throw new RuntimeException('السجل غير صحيح.');

            $stmt = $pdo->prepare("
                UPDATE faqs
                SET
                    status = CASE
                        WHEN status = 'PUBLISHED' THEN 'DRAFT'
                        ELSE 'PUBLISHED'
                    END,
                    updated_by = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $stmt->execute([$currentUserId ?: null, $id]);

            $message = 'تم تحديث حالة النشر.';
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0); if($id<=0)throw new RuntimeException('السجل غير صحيح.');

            $stmt = $pdo->prepare("DELETE FROM faqs WHERE id = ?");
            $stmt->execute([$id]);

            $message = 'تم حذف السؤال.';
            $editId = 0;
        }
        $contentAudit->record('faqs',$id,$currentUserId,$oldContent,$action==='delete'?null:$contentAudit->snapshot('faqs',$id));
        $pdo->commit();
    }

    if ($editId > 0) {
        $stmt = $pdo->prepare("
            SELECT id, question, answer, status, sort_order
            FROM faqs
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$editId]);
        $editFaq = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    $faqs = $pdo->query("
        SELECT
            id,
            question,
            answer,
            status,
            sort_order,
            created_at,
            updated_at
        FROM faqs
        ORDER BY sort_order ASC, id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $e) {
    if($pdo->inTransaction())$pdo->rollBack();
    $message = \Horses\Services\OperationalRules::publicError($e);
    $messageType = 'error';
    $faqs = $faqs ?? [];
}

$sidebarPath =
    $sidebarFile
    ?? ((dirname(__DIR__,3) . '/site_admin') . '/../includes/sidebars/sidebar_website_admin.php');
require dirname(__DIR__,2) . '/Views/site_admin/faqs.php';
