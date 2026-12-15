<?php

declare(strict_types=1);

namespace Horses\Models;

use PDO;

final class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private const SELECT = 'SELECT u.id,u.full_name,u.username,u.email,u.password_hash,u.auth_version,u.must_change_password,u.is_active,u.role_id,r.code AS role_code,r.name_ar AS role_name FROM users u INNER JOIN roles r ON r.id=u.role_id ';

    public function byUsername(string $name): ?array
    {
        $s = $this->db->prepare(
            self::SELECT . 'WHERE u.username=? LIMIT 1'
        );

        $s->execute([$name]);

        return $s->fetch() ?: null;
    }

    public function byId(int $id): ?array
    {
        $s = $this->db->prepare(
            self::SELECT . 'WHERE u.id=? LIMIT 1'
        );

        $s->execute([$id]);

        return $s->fetch() ?: null;
    }

    public function roles(): array
    {
        return $this->db->query(
            "SELECT id,code,name_ar FROM roles WHERE code NOT IN ('ADMIN','WEBSITE_ADMIN') ORDER BY id"
        )->fetchAll();
    }

    public function register(
        string $name,
        string $username,
        string $email,
        int $role,
        string $hash
    ): bool {
        // Check role in the INSERT itself; unique constraints cover concurrent duplicates.
        $s = $this->db->prepare(
            "INSERT INTO users (full_name,username,email,password_hash,role_id,is_active) SELECT ?,?,?,?,id,0 FROM roles WHERE id=? AND code NOT IN ('ADMIN','WEBSITE_ADMIN')"
        );

        $s->execute([
            $name,
            $username,
            $email,
            $hash,
            $role
        ]);

        return $s->rowCount() === 1;
    }

    public function touch(int $id): void
    {
        $s = $this->db->prepare(
            'UPDATE users SET last_login_at=NOW() WHERE id=?'
        );

        $s->execute([$id]);
    }

    public function changePassword(
        int $id,
        string $current,
        string $new,
        string $expectedStamp
    ): bool {
        $this->db->beginTransaction();

        try {
            $q = $this->db->prepare(
                'SELECT password_hash,is_active,auth_version FROM users WHERE id=? FOR UPDATE'
            );

            $q->execute([$id]);

            $row = $q->fetch();

            if (
                !$row ||
                (int) $row['is_active'] !== 1 ||
                !hash_equals(
                    \Horses\Core\Session::stamp($row),
                    $expectedStamp
                ) ||
                !password_verify($current, $row['password_hash']) ||
                password_verify($new, $row['password_hash'])
            ) {
                $this->db->rollBack();

                return false;
            }

            $hash = password_hash($new, PASSWORD_DEFAULT);

            $q = $this->db->prepare(
                'UPDATE users SET password_hash=?,auth_version=auth_version+1,must_change_password=0 WHERE id=?'
            );

            $q->execute([$hash, $id]);

            $q = $this->db->prepare(
                'INSERT INTO audit_logs (user_id,action,entity_type,entity_id,old_values,new_values,ip_address,user_agent) VALUES (?,?,?,?,?,?,?,?)'
            );

            $q->execute([
                $id,
                'CHANGE_PASSWORD',
                'USER',
                $id,
                '{"password":"********"}',
                '{"password_changed":true}',
                substr(
                    (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
                    0,
                    45
                ) ?: null,
                substr(
                    (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''),
                    0,
                    500
                ) ?: null
            ]);

            $this->db->commit();

            return true;

        } catch (\Throwable $e) {
            if ($this->db->inTransaction())
                $this->db->rollBack();

            throw $e;
        }
    }
}
