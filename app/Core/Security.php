<?php

declare(strict_types=1);

namespace App\Core;

class Security
{
    public static function generateCsrfToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    public static function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            return self::generateCsrfToken();
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        if ($token === null || $token === '' || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals((string) $_SESSION['csrf_token'], $token);
    }

    public static function regenerateCsrfToken(): string
    {
        unset($_SESSION['csrf_token']);
        return self::generateCsrfToken();
    }

    public static function csrfField(): string
    {
        $token = self::e(self::getCsrfToken());
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeString(string $value): string
    {
        return trim($value);
    }

    public static function sanitizeEmail(string $email): string
    {
        return strtolower(filter_var(trim($email), FILTER_SANITIZE_EMAIL) ?: '');
    }
}
