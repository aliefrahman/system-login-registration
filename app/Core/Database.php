<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?PDO $connection = null;

    public static function init(array $config): void
    {
        if (self::$connection !== null) {
            return;
        }

        $driver = (string) ($config['connection'] ?? 'pgsql');
        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (int) ($config['port'] ?? 5432);
        $dbName = (string) ($config['name'] ?? 'multi_role_auth');
        $user = (string) ($config['user'] ?? 'postgres');
        $pass = (string) ($config['pass'] ?? '');

        if ($driver !== 'pgsql') {
            throw new RuntimeException("Unsupported database driver: {$driver}. Expected 'pgsql'.");
        }

        $dsn = "pgsql:host={$host};port={$port};dbname={$dbName}";

        try {
            self::$connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log('PostgreSQL connection failed: ' . $e->getMessage());
            throw new RuntimeException('Koneksi database gagal. Silakan coba lagi nanti.');
        }
    }

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            throw new RuntimeException('Database belum diinisialisasi.');
        }

        return self::$connection;
    }
}
