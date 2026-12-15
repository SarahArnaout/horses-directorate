<?php

declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

$activePage = 'website-article-form';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

$article = [
    'type'         => 'NEWS',
    'main_title'   => '',
    'subtitle'     => '',
    'slug'         => '',
    'content'      => '',
    'image_url'    => '',
    'status'       => 'DRAFT',
    'published_at' => '',
];


/*
|--------------------------------------------------------------------------
| Load Article
|--------------------------------------------------------------------------
*/

if ($id > 0) {
    $stmt = $pdo->prepare(
        'SELECT * FROM articles WHERE id = ? LIMIT 1'
    );

    $stmt->execute([$id]);

    $found = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$found) {
        http_response_code(404);
        exit('المحتوى غير موجود');
    }

    $article = array_merge($article, $found);
}


/*
|--------------------------------------------------------------------------
| Handle Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($article as $key => $oldValue) {
        if (
            isset($_POST[$key]) &&
            !in_array($key, ['image_url', 'slug'], true)
        ) {
            $article[$key] = trim(
                (string) $_POST[$key]
            );
        }
    }

    try {

        /*
        |--------------------------------------------------------------------------
        | CSRF
        |--------------------------------------------------------------------------
        */

        verifyWebsiteAdminCsrf();
        $pdo->beginTransaction();
        $contentAudit=new \Horses\Services\ContentAuditService($pdo);
        $oldContent=$contentAudit->snapshot('articles',$id);


        /*
        |--------------------------------------------------------------------------
        | Form Values
        |--------------------------------------------------------------------------
        */

        $title = trim(
            (string) ($_POST['main_title'] ?? '')
        );

        $subtitle = trim(
            (string) ($_POST['subtitle'] ?? '')
        );

        $content = trim(
            (string) ($_POST['content'] ?? '')
        );


        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        if ($title === '' || $content === '') {
            throw new RuntimeException(
                'العنوان الرئيسي والموضوع حقول مطلوبة.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Type
        |--------------------------------------------------------------------------
        */

        $type = ($_POST['type'] ?? 'NEWS') === 'ARTICLE'
            ? 'ARTICLE'
            : 'NEWS';


        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        $status = ($_POST['status'] ?? 'DRAFT') === 'PUBLISHED'
            ? 'PUBLISHED'
            : 'DRAFT';


        /*
        |--------------------------------------------------------------------------
        | Published Date
        |--------------------------------------------------------------------------
        */

        $publishedAtRaw = trim(
            (string) ($_POST['published_at'] ?? '')
        );

        $publishedAt = null;

        if ($publishedAtRaw !== '') {
            $publishedAt = str_replace(
                'T',
                ' ',
                $publishedAtRaw
            );

            if (strlen($publishedAtRaw) === 16) {
                $publishedAt .= ':00';
            }
        }

        if (
            $status === 'PUBLISHED' &&
            !$publishedAt
        ) {
            $publishedAt = date('Y-m-d H:i:s');
        }


        /*
        |--------------------------------------------------------------------------
        | Article Image
        |--------------------------------------------------------------------------
        */

        $newUploadedImage = uploadWebsiteImage(
            'image',
            'articles'
        );
        $image=$newUploadedImage ?: ($oldContent['image_url'] ?? null);


        /*
        |--------------------------------------------------------------------------
        | Automatic SEO Slug
        |--------------------------------------------------------------------------
        |
        | الرابط ينشأ مرة واحدة تلقائياً ويبقى ثابتاً عند تعديل العنوان،
        | حمايةً للـ SEO والروابط المنشورة.
        |
        */

        $slug = trim(
            (string) ($oldContent['slug'] ?? '')
        );

        if ($slug === '') {
            $slug = autoSeoSlug(
                $pdo,
                'articles',
                $title,
                $type === 'NEWS' ? 'news' : 'article',
                $id
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Update Article
        |--------------------------------------------------------------------------
        */

        if ($id > 0) {
            $stmt = $pdo->prepare(
                '
                UPDATE articles
                SET
                    type = ?,
                    main_title = ?,
                    subtitle = ?,
                    slug = ?,
                    content = ?,
                    image_url = ?,
                    meta_title = NULL,
                    meta_description = NULL,
                    status = ?,
                    published_at = ?,
                    updated_by = ?
                WHERE id = ?
                '
            );

            $stmt->execute([
                $type,
                $title,
                $subtitle,
                $slug,
                $content,
                $image,
                $status,
                $publishedAt,
                (int) $currentUser['id'],
                $id,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Insert Article
        |--------------------------------------------------------------------------
        */

        else {
            $stmt = $pdo->prepare(
                '
                INSERT INTO articles (
                    type,
                    main_title,
                    subtitle,
                    slug,
                    content,
                    image_url,
                    meta_title,
                    meta_description,
                    status,
                    published_at,
                    created_by,
                    updated_by
                )
                VALUES (
                    ?, ?, ?, ?, ?, ?,
                    NULL, NULL,
                    ?, ?, ?, ?
                )
                '
            );

            $stmt->execute([
                $type,
                $title,
                $subtitle,
                $slug,
                $content,
                $image,
                $status,
                $publishedAt,
                (int) $currentUser['id'],
                (int) $currentUser['id'],
            ]);

            $id = (int) $pdo->lastInsertId();
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        $contentAudit->record('articles',$id,(int)$currentUser['id'],$oldContent,$contentAudit->snapshot('articles',$id));
        $pdo->commit();
        header(
            'Location: ' .
            BASE_URL .
            '/site_admin/articles.php'
        );

        exit;

    } catch (Throwable $e) {
        if($pdo->inTransaction())$pdo->rollBack();
        if(!empty($newUploadedImage)) { $uploadedPath=dirname(__DIR__,4).'/'.$newUploadedImage; if(is_file($uploadedPath))@unlink($uploadedPath); }
        $error = \Horses\Services\OperationalRules::publicError($e);
    }
}


/*
|--------------------------------------------------------------------------
| Published Date Input
|--------------------------------------------------------------------------
*/

$publishedInput = !empty($article['published_at'])
    ? date(
        'Y-m-d\TH:i',
        strtotime((string) $article['published_at'])
    )
    : '';


/*
|--------------------------------------------------------------------------
| Page Layout
|--------------------------------------------------------------------------
*/
require dirname(__DIR__,2) . '/Views/site_admin/article_form.php';
