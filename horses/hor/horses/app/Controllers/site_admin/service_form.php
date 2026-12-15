<?php

declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

$activePage = 'website-service-form';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$error = '';

$service = [
    'title' => '',
    'short_description' => '',
    'content' => '',
    'beneficiaries' => '',
    'requirements' => '',
    'documents' => '',
    'steps' => '',
    'duration_text' => '',
    'fees_text' => '',
    'notes' => '',
    'icon' => '',
    'image_url' => '',
    'slug' => '',
    'status' => 'DRAFT',
    'sort_order' => 0
];

if ($id > 0) {

    $stmt = $pdo->prepare(
        'SELECT * FROM services WHERE id=? LIMIT 1'
    );

    $stmt->execute([$id]);

    $found = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$found) {
        http_response_code(404);
        exit('الخدمة غير موجودة');
    }

    $service = array_merge($service, $found);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach (array_keys($service) as $key) {

        if (
            isset($_POST[$key]) &&
            !in_array(
                $key,
                [
                    'id',
                    'created_at',
                    'updated_at',
                    'created_by',
                    'updated_by',
                    'image_url',
                    'slug'
                ],
                true
            )
        )
            $service[$key] = trim((string) $_POST[$key]);
    }

    try {

        verifyWebsiteAdminCsrf();
        $pdo->beginTransaction();
        $contentAudit=new \Horses\Services\ContentAuditService($pdo);
        $oldContent=$contentAudit->snapshot('services',$id);

        $title = trim((string) ($_POST['title'] ?? ''));
        $short = trim((string) ($_POST['short_description'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));

        if ($title === '' || $content === '')
            throw new RuntimeException(
                'عنوان الخدمة ونبذة الخدمة الكاملة حقول مطلوبة.'
            );

        $status = (($_POST['status'] ?? 'DRAFT') === 'PUBLISHED')
            ? 'PUBLISHED'
            : 'DRAFT';

        $newUploadedImage = uploadWebsiteImage('image', 'services');
        $image=$newUploadedImage ?: ($oldContent['image_url'] ?? null);

        $slug = trim((string) ($oldContent['slug'] ?? ''));

        if ($slug === '')
            $slug = autoSeoSlug(
                $pdo,
                'services',
                $title,
                'service',
                $id
            );

        $values = [
            $title,
            $short,
            $content,
            trim((string) ($_POST['beneficiaries'] ?? '')),
            trim((string) ($_POST['requirements'] ?? '')),
            trim((string) ($_POST['documents'] ?? '')),
            trim((string) ($_POST['steps'] ?? '')),
            trim((string) ($_POST['duration_text'] ?? '')),
            trim((string) ($_POST['fees_text'] ?? '')),
            trim((string) ($_POST['notes'] ?? '')),
            trim((string) ($_POST['icon'] ?? '')),
            $image,
            $slug,
            $status,
            (int) ($_POST['sort_order'] ?? 0)
        ];

        if ($id > 0) {

            $stmt = $pdo->prepare(
                "UPDATE services SET title=?,short_description=?,content=?,beneficiaries=?,requirements=?,documents=?,steps=?,duration_text=?,fees_text=?,notes=?,icon=?,image_url=?,slug=?,meta_title=NULL,meta_description=NULL,status=?,sort_order=?,updated_by=? WHERE id=?"
            );

            $stmt->execute([
                ...$values,
                (int) $currentUser['id'],
                $id
            ]);

        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO services (title,short_description,content,beneficiaries,requirements,documents,steps,duration_text,fees_text,notes,icon,image_url,slug,meta_title,meta_description,status,sort_order,created_by,updated_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,NULL,NULL,?,?,?,?)"
            );

            $stmt->execute([
                ...$values,
                (int) $currentUser['id'],
                (int) $currentUser['id']
            ]);

            $id = (int) $pdo->lastInsertId();
        }

        $contentAudit->record('services',$id,(int)$currentUser['id'],$oldContent,$contentAudit->snapshot('services',$id));
        $pdo->commit();
        header('Location: ' . BASE_URL . '/site_admin/services.php');
        exit;

    } catch (Throwable $e) {
        if($pdo->inTransaction())$pdo->rollBack();
        if(!empty($newUploadedImage)) { $uploadedPath=dirname(__DIR__,4).'/'.$newUploadedImage; if(is_file($uploadedPath))@unlink($uploadedPath); }

        $error = \Horses\Services\OperationalRules::publicError($e);
    }
}
require dirname(__DIR__,2) . '/Views/site_admin/service_form.php';
