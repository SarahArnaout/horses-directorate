<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

$activePage = 'website-location-form';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$error = '';

$location = [
    'governorate_id' => '',
    'place_name' => '',
    'supervisor_name' => '',
    'phone' => '',
    'address' => '',
    'notes' => '',
    'sort_order' => 0,
    'status' => 'PUBLISHED',
];

$governorates = $pdo->query("
    SELECT
        id,
        name_ar
    FROM governorates
    ORDER BY name_ar ASC
")->fetchAll(PDO::FETCH_ASSOC);


if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM directorate_locations
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$id]);

    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$existing) {
        http_response_code(404);
        exit('المكان غير موجود.');
    }

    $location = array_merge($location, $existing);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        verifyWebsiteAdminCsrf();
        $pdo->beginTransaction();
        $contentAudit=new \Horses\Services\ContentAuditService($pdo);
        $oldContent=$contentAudit->snapshot('directorate_locations',$id);

        $location['governorate_id'] =
            (int)($_POST['governorate_id'] ?? 0);

        $location['place_name'] =
            trim((string)($_POST['place_name'] ?? ''));

        $location['supervisor_name'] =
            trim((string)($_POST['supervisor_name'] ?? ''));

        $location['phone'] =
            trim((string)($_POST['phone'] ?? ''));

        $location['address'] =
            trim((string)($_POST['address'] ?? ''));

        $location['notes'] =
            trim((string)($_POST['notes'] ?? ''));

        $location['sort_order'] =
            (int)($_POST['sort_order'] ?? 0);

        $location['status'] =
            ($_POST['status'] ?? '') === 'DRAFT'
                ? 'DRAFT'
                : 'PUBLISHED';


        if ((int)$location['governorate_id'] <= 0) {
            throw new RuntimeException('اختر المحافظة.');
        }

        if ($location['place_name'] === '') {
            throw new RuntimeException('اسم المكان مطلوب.');
        }

        if ($location['supervisor_name'] === '') {
            throw new RuntimeException('اسم المشرف مطلوب.');
        }

        if ($location['phone'] === '') {
            throw new RuntimeException('رقم التواصل مطلوب.');
        }

        if (mb_strlen($location['place_name'], 'UTF-8') > 200) {
            throw new RuntimeException('اسم المكان طويل جداً.');
        }

        if (mb_strlen($location['supervisor_name'], 'UTF-8') > 200) {
            throw new RuntimeException('اسم المشرف طويل جداً.');
        }

        if (mb_strlen($location['phone'], 'UTF-8') > 50) {
            throw new RuntimeException('رقم التواصل طويل جداً.');
        }

        if (mb_strlen($location['address'], 'UTF-8') > 500) {
            throw new RuntimeException('العنوان طويل جداً.');
        }


        $checkGovernorate = $pdo->prepare("
            SELECT COUNT(*)
            FROM governorates
            WHERE id = ?
        ");

        $checkGovernorate->execute([
            (int)$location['governorate_id']
        ]);

        if (!(int)$checkGovernorate->fetchColumn()) {
            throw new RuntimeException('المحافظة المحددة غير موجودة.');
        }


        if ($id > 0) {

            $stmt = $pdo->prepare("
                UPDATE directorate_locations
                SET
                    governorate_id = ?,
                    place_name = ?,
                    supervisor_name = ?,
                    phone = ?,
                    address = ?,
                    notes = ?,
                    sort_order = ?,
                    status = ?,
                    updated_by = ?
                WHERE id = ?
            ");

            $stmt->execute([
                (int)$location['governorate_id'],
                $location['place_name'],
                $location['supervisor_name'],
                $location['phone'],
                $location['address'] !== '' ? $location['address'] : null,
                $location['notes'] !== '' ? $location['notes'] : null,
                (int)$location['sort_order'],
                $location['status'],
                (int)$currentUser['id'],
                $id,
            ]);

        } else {

            $stmt = $pdo->prepare("
                INSERT INTO directorate_locations (
                    governorate_id,
                    place_name,
                    supervisor_name,
                    phone,
                    address,
                    notes,
                    sort_order,
                    status,
                    created_by,
                    updated_by
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                (int)$location['governorate_id'],
                $location['place_name'],
                $location['supervisor_name'],
                $location['phone'],
                $location['address'] !== '' ? $location['address'] : null,
                $location['notes'] !== '' ? $location['notes'] : null,
                (int)$location['sort_order'],
                $location['status'],
                (int)$currentUser['id'],
                (int)$currentUser['id'],
            ]);
        }

        if($id===0)$id=(int)$pdo->lastInsertId();
        $contentAudit->record('directorate_locations',$id,(int)$currentUser['id'],$oldContent,$contentAudit->snapshot('directorate_locations',$id));
        $pdo->commit();
        header(
            'Location: '
            . BASE_URL
            . '/site_admin/locations.php'
        );

        exit;

    } catch (Throwable $e) {
        if($pdo->inTransaction())$pdo->rollBack();
        $error = \Horses\Services\OperationalRules::publicError($e);
    }
}
require dirname(__DIR__,2) . '/Views/site_admin/location_form.php';
