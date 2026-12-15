<?php

declare(strict_types=1);

namespace Horses\Services;

use Horses\Core\Session;
use Horses\Models\User;

final class AuthService
{
    public const ROLES = [
        'ADMIN',
        'SAMPLES_DEPARTMENT',
        'REGISTRATION_DEPARTMENT',
        'IMPORT_EXPORT_DEPARTMENT',
        'EVENTS_DEPARTMENT',
        'PEDIGREE_DEPARTMENT',
        'WEBSITE_ADMIN'
    ];

    private User $users;

    public function __construct(User $users)
    {
        $this->users = $users;
    }

    public static function matchesSession(?array $user, array $session): bool
    {
        $saved = $session['user'] ?? [];
        $stamp = $session['auth_stamp'] ?? null;

        return $user !== null &&
            (int) $user['is_active'] === 1 &&
            (int) $user['id'] === (int) ($saved['id'] ?? 0) &&
            (int) $user['role_id'] === (int) ($saved['role_id'] ?? 0) &&
            $user['role_code'] === ($saved['role_code'] ?? null) &&
            in_array($user['role_code'], self::ROLES, true) &&
            is_string($stamp) &&
            hash_equals(Session::stamp($user), $stamp);
    }

    public function current(): ?array
    {
        if (empty($_SESSION['user']['id']) || Session::expired(time()))
            return null;

        $u = $this->users->byId((int) $_SESSION['user']['id']);

        if (!self::matchesSession($u, $_SESSION))
            return null;

        $_SESSION['auth_seen'] = time();

        $_SESSION['must_change_password'] = (int) $u['must_change_password'] === 1;

        $_SESSION['user']['full_name'] = $u['full_name'];
        $_SESSION['user']['username'] = $u['username'];
        $_SESSION['user']['role_name'] = $u['role_name'];

        return $_SESSION['user'];
    }

    public function login(string $username, string $password): bool
    {
        $u = $this->users->byUsername($username);

        // Dummy hash for nonexistent accounts to reduce username timing differences.
        $hash = $u['password_hash'] ?? '$2y$10$k65qxV1dxUwS9qHLx3JZ5evui1IOzgjjv6yw8lZ4OPoH1/Ty8g/ey';

        $ok = password_verify($password, $hash);

        if (
            !$u ||
            !$ok ||
            (int) $u['is_active'] !== 1 ||
            !in_array($u['role_code'], self::ROLES, true)
        )
            return false;

        $this->users->touch((int) $u['id']);

        Session::establish($u);

        $_SESSION['must_change_password'] = (int) $u['must_change_password'] === 1;

        return true;
    }
}
