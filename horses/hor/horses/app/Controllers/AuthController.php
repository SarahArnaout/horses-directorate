<?php

declare(strict_types=1);

namespace Horses\Controllers;

use Horses\Core\Session;
use Horses\Models\User;
use Horses\Models\RateLimit;
use Horses\Services\AuthService;
use PDOException;

final class AuthController
{
    private User $users;
    private RateLimit $limits;
    private AuthService $auth;

    public function __construct(
        User $users,
        RateLimit $limits,
        AuthService $auth
    ) {
        $this->users = $users;
        $this->limits = $limits;
        $this->auth = $auth;
    }

    private static function field(string $key): string
    {
        return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    }

    private static function flash(
        string $message,
        string $type = 'error',
        string $tab = 'loginForm'
    ): void {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
        $_SESSION['open_tab'] = $tab;

        header('Location: ' . BASE_URL . '/index.php', true, 303);

        exit;
    }

    private static function length(string $s): int
    {
        return preg_match_all('/./us', $s, $m) ?: 0;
    }

    public function show(): void
    {
        if (!empty($_SESSION['user']['id'])) {

            if ($this->auth->current() !== null) {
                header(
                    'Location: ' . BASE_URL . (
                        !empty($_SESSION['must_change_password'])
                            ? '/change_password.php'
                            : '/dashboard.php'
                    ),
                    true,
                    303
                );

                exit;
            }

            // Keep a fresh anonymous session, not the revoked authentication state.
            $_SESSION = [];

            session_regenerate_id(true);
        }

        $message = $_SESSION['message'] ?? null;
        $messageType = $_SESSION['message_type'] ?? 'error';
        $openTab = $_SESSION['open_tab'] ?? 'loginForm';

        unset(
            $_SESSION['message'],
            $_SESSION['message_type'],
            $_SESSION['open_tab']
        );

        $roles = $this->users->roles();

        Session::token();

        require dirname(__DIR__) . '/Views/auth/login.php';
    }

    public function submit(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);

            header('Allow: POST');

            return;
        }

        if (!Session::validToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);

            echo 'انتهت صلاحية النموذج. أعد تحميل الصفحة.';

            return;
        }

        $action = self::field('action');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        if ($action === 'login') {

            $name = trim(self::field('username'));
            $pass = self::field('password');

            if (
                !$this->limits->allow('login-ip', $ip, 30, 900) ||
                !$this->limits->allow(
                    'login-account-ip',
                    $ip . '|' . strtolower($name),
                    8,
                    900
                )
            ) {
                http_response_code(429);

                header('Retry-After: 900');

                echo 'محاولات كثيرة. حاول لاحقاً.';

                return;
            }

            if (
                $name === '' ||
                strlen($name) > 320 ||
                $pass === '' ||
                strlen($pass) > 1024 ||
                strpos($pass, "\0") !== false
            )
                self::flash(
                    'تعذر تسجيل الدخول. تحقق من البيانات أو راجع مدير النظام.'
                );

            $account = $this->users->byUsername($name);

            if (
                $account !== null &&
                !$this->limits->allow(
                    'login-account',
                    (string) $account['id'],
                    20,
                    900
                )
            ) {
                http_response_code(429);

                header('Retry-After: 900');

                echo 'محاولات كثيرة. حاول لاحقاً.';

                return;
            }

            if (!$this->auth->login($name, $pass))
                self::flash(
                    'تعذر تسجيل الدخول. تحقق من البيانات أو راجع مدير النظام.'
                );

            header(
                'Location: ' . BASE_URL . (
                    !empty($_SESSION['must_change_password'])
                        ? '/change_password.php'
                        : '/dashboard.php'
                ),
                true,
                303
            );

            exit;
        }

        if ($action === 'register') {

            if (!$this->limits->allow('register-ip', $ip, 5, 3600)) {
                http_response_code(429);

                header('Retry-After: 3600');

                echo 'محاولات كثيرة. حاول لاحقاً.';

                return;
            }

            $name = trim(self::field('full_name'));
            $username = trim(self::field('username'));
            $email = trim(self::field('email'));
            $pass = self::field('password');
            $confirm = self::field('confirm_password');

            $role = filter_var(
                self::field('role_id'),
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 1,
                        'max_range' => 255
                    ]
                ]
            );

            if (
                self::length($name) < 1 ||
                self::length($name) > 150 ||
                self::length($username) < 1 ||
                self::length($username) > 80 ||
                strlen($email) > 190 ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                $role === false ||
                strlen($pass) < 12 ||
                strlen($pass) > 72 ||
                strpos($pass, "\0") !== false ||
                $pass !== $confirm
            )
                self::flash(
                    'تحقق من الحقول. كلمة المرور الجديدة من 12 إلى 72 بايت ويجب تأكيدها.',
                    'error',
                    'registerForm'
                );

            try {
                $ok = $this->users->register(
                    $name,
                    $username,
                    $email,
                    (int) $role,
                    password_hash($pass, PASSWORD_DEFAULT)
                );

            } catch (PDOException $e) {

                if ((int) ($e->errorInfo[1] ?? 0) !== 1062)
                    throw $e;

                $ok = false;
            }

            if (!$ok)
                self::flash(
                    'تعذر إنشاء الحساب بهذه البيانات.',
                    'error',
                    'registerForm'
                );

            self::flash(
                'تم إرسال طلب إنشاء الحساب بنجاح. الحساب بانتظار موافقة مدير النظام.',
                'success'
            );
        }

        self::flash('الطلب غير صالح.');
    }

    public static function logout(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
            $token = Session::token();

            require dirname(__DIR__) . '/Views/auth/logout.php';

            return;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);

            header('Allow: GET, POST');

            return;
        }

        if (!Session::validToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);

            echo 'انتهت صلاحية النموذج.';

            return;
        }

        Session::destroy();

        header('Location: ' . BASE_URL . '/index.php', true, 303);

        exit;
    }
}
