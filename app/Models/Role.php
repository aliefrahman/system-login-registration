<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Role
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, name, slug, created_at FROM roles ORDER BY id ASC');
        return $stmt->fetchAll() ?: [];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, slug FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, slug FROM roles WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function create(string $name, string $slug): int
    {
        $stmt = $this->db->prepare('INSERT INTO roles (name, slug) VALUES (:name, :slug) RETURNING id');
        $stmt->execute(['name' => $name, 'slug' => $slug]);
        return (int) $stmt->fetchColumn();
    }

    public function update(int $id, string $name, string $slug): bool
    {
        $stmt = $this->db->prepare('UPDATE roles SET name = :name, slug = :slug WHERE id = :id');
        return $stmt->execute(['id' => $id, 'name' => $name, 'slug' => $slug]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM roles WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function existsBySlug(string $slug, ?int $exceptId = null): bool
    {
        if ($exceptId !== null) {
            $stmt = $this->db->prepare('SELECT 1 FROM roles WHERE slug = :slug AND id <> :id LIMIT 1');
            $stmt->execute(['slug' => $slug, 'id' => $exceptId]);
        } else {
            $stmt = $this->db->prepare('SELECT 1 FROM roles WHERE slug = :slug LIMIT 1');
            $stmt->execute(['slug' => $slug]);
        }
        return $stmt->fetchColumn() !== false;
    }
}
