<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

class RateLimiter
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function tooManyAttempts(string $key, int $maxAttempts): bool
    {
        $stmt = $this->db->prepare(
            'SELECT attempts, reset_at
             FROM rate_limits
             WHERE key_hash = :key_hash
             LIMIT 1'
        );
        $stmt->execute(['key_hash' => $this->hashKey($key)]);
        $row = $stmt->fetch();

        if ($row === false) {
            return false;
        }

        if (strtotime((string) $row['reset_at']) <= time()) {
            $this->clear($key);
            return false;
        }

        return (int) $row['attempts'] >= $maxAttempts;
    }

    public function hit(string $key, int $decaySeconds): void
    {
        $keyHash = $this->hashKey($key);
        $now = time();
        $resetAt = gmdate('Y-m-d H:i:sP', $now + $decaySeconds);
        $nowFormatted = gmdate('Y-m-d H:i:sP', $now);

        $stmt = $this->db->prepare(
            'INSERT INTO rate_limits (key_hash, attempts, reset_at)
             VALUES (:key_hash, 1, :reset_at)
             ON CONFLICT (key_hash) DO UPDATE
             SET attempts = CASE
                 WHEN rate_limits.reset_at <= :now_ts THEN 1
                 ELSE rate_limits.attempts + 1
             END,
             reset_at = CASE
                 WHEN rate_limits.reset_at <= :now_ts_reset THEN :new_reset_at
                 ELSE rate_limits.reset_at
             END'
        );

        $stmt->execute([
            'key_hash' => $keyHash,
            'reset_at' => $resetAt,
            'now_ts' => $nowFormatted,
            'now_ts_reset' => $nowFormatted,
            'new_reset_at' => $resetAt,
        ]);

        // Opportunistically prune expired entries (~5% of hits) to prevent unbounded growth.
        if (random_int(1, 20) === 1) {
            $this->pruneExpired();
        }
    }

    public function pruneExpired(): int
    {
        $stmt = $this->db->prepare('DELETE FROM rate_limits WHERE reset_at <= NOW()');
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function clear(string $key): void
    {
        $stmt = $this->db->prepare('DELETE FROM rate_limits WHERE key_hash = :key_hash');
        $stmt->execute(['key_hash' => $this->hashKey($key)]);
    }

    public static function clientIp(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    private function hashKey(string $key): string
    {
        return hash('sha256', $key);
    }
}
