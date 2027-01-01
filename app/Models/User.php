<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.id, u.name, u.email, u.password, u.role_id, u.is_verified, u.created_at,
                    r.name AS role_name, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.id, u.name, u.email, u.role_id, u.is_verified, u.created_at,
                    r.name AS role_name, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public function findByVerificationCode(string $code): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.id, u.name, u.email, u.is_verified, u.role_id,
                    r.name AS role_name, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.verification_code = :code
             LIMIT 1'
        );
        $stmt->execute(['code' => $code]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public function existsByEmail(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);

        return $stmt->fetchColumn() !== false;
    }

    public function existsByEmailExcept(string $email, int $exceptId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email = :email AND id <> :id LIMIT 1');
        $stmt->execute(['email' => $email, 'id' => $exceptId]);
        return $stmt->fetchColumn() !== false;
    }

    public function create(string $name, string $email, string $hashedPassword, string $roleSlug, string $verificationCode): int
    {
        $roleModel = new Role();
        $role = $roleModel->findBySlug($roleSlug);
        if ($role === null) {
            throw new \RuntimeException('Role tidak valid.');
        }

        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password, role_id, verification_code, is_verified)
             VALUES (:name, :email, :password, :role_id, :verification_code, FALSE)
             RETURNING id'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'role_id' => (int) $role['id'],
            'verification_code' => $verificationCode,
            'verification_expires_at' => $expiresAt,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function markVerified(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users
             SET is_verified = TRUE, verification_code = NULL, verification_expires_at = NULL
             WHERE id = :id'
        );

        return $stmt->execute(['id' => $id]);
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT u.id, u.name, u.email, u.is_verified, u.created_at,
                    r.name AS role_name, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             ORDER BY u.id ASC'
        );
        return $stmt->fetchAll() ?: [];
    }

    public function update(int $id, string $name, string $email, string $roleSlug): bool
    {
        $roleModel = new Role();
        $role = $roleModel->findBySlug($roleSlug);
        if ($role === null) {
            throw new \RuntimeException('Role tidak valid.');
        }

        $stmt = $this->db->prepare(
            'UPDATE users
             SET name = :name, email = :email, role_id = :role_id
             WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'role_id' => (int) $role['id'],
        ]);
    }

    public function updatePassword(int $id, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET password = :password WHERE id = :id'
        );
        return $stmt->execute(['id' => $id, 'password' => $hashedPassword]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM users');
        return (int) $stmt->fetchColumn();
    }
}
