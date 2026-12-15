<?php

declare(strict_types=1);

namespace Horses\Controllers;

use Horses\Core\Session;
use Horses\Models\RateLimit;
use Horses\Models\User;

final class PasswordController
{
    private User $users;
    private RateLimit $limits;

    public function __construct(User $users, RateLimit $limits)
    {
        $this->users = $users;
        $this->limits = $limits;
    }

    public function handle(array $currentUser, string $sidebarFile): void
    {
        $activePage = 'change-password';
        $message = '';
        $messageType = 'error';

        Session::token();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

            if (!Session::validToken($_POST['csrf_token'] ?? null)) {
                http_response_code(403);

                $message = 'انتهت صلاحية النموذج.';
            }

            elseif (!$this->limits->allow(
                'password-change',
                (string) $currentUser['id'],
                5,
                900
            )) {
                http_response_code(429);

                header('Retry-After: 900');

                $message = 'محاولات كثيرة. حاول لاحقاً.';
            }

            else {
                $old = $_POST['current_password'] ?? null;
                $new = $_POST['new_password'] ?? null;
                $confirm = $_POST['confirm_password'] ?? null;

                if (
                    !is_string($old) ||
                    !is_string($new) ||
                    !is_string($confirm) ||
                    $old === '' ||
                    strlen($old) > 1024 ||
                    strpos($old, "\0") !== false ||
                    strpos($new, "\0") !== false ||
                    strlen($new) < 12 ||
                    strlen($new) > 72 ||
                    $new !== $confirm
                )
                    $message = 'تحقق من الحقول. كلمة المرور الجديدة من 12 إلى 72 بايت.';

                elseif (!$this->users->changePassword(
                    (int) $currentUser['id'],
                    $old,
                    $new,
                    (string) $_SESSION['auth_stamp']
                ))
                    $message = 'تعذر تغيير كلمة المرور. تحقق من الحالية واختر كلمة جديدة مختلفة.';

                else {
                    // All old sessions become invalid because their password stamp is stale.
                    // Rotate the current session too, and require fresh authentication.

                    $_SESSION = [];

                    if (!session_regenerate_id(true))
                        throw new \RuntimeException('Session rotation failed');

                    $_SESSION['message'] = 'تم تغيير كلمة المرور. سجل الدخول مجدداً.';
                    $_SESSION['message_type'] = 'success';
                    $_SESSION['open_tab'] = 'loginForm';

                    header('Location: ' . BASE_URL . '/index.php', true, 303);

                    exit;
                }
            }

        } elseif (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);

            header('Allow: GET, POST');

            return;
        }

        require dirname(__DIR__) . '/Views/auth/change_password.php';
    }
}
