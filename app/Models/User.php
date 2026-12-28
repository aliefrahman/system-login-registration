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
            'SELECT id, name, email, password, role, verification_code, is_verified, created_at
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, role, is_verified, created_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user === false ? null : $user;
    }

    public function findByVerificationCode(string $code): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, is_verified
             FROM users
             WHERE verification_code = :code
               AND verification_expires_at IS NOT NULL
               AND verification_expires_at > NOW()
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

    public function create(
        string $name,
        string $email,
        string $hashedPassword,
        string $role,
        string $verificationCode,
        int $verificationTtlSeconds = 86400
    ): int {
        $expiresAt = gmdate('Y-m-d H:i:sP', time() + $verificationTtlSeconds);

        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password, role, verification_code, verification_expires_at, is_verified)
             VALUES (:name, :email, :password, :role, :verification_code, :verification_expires_at, FALSE)
             RETURNING id'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => $role,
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

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM users');
        return (int) $stmt->fetchColumn();
    }
}
