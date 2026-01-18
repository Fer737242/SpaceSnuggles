<?php

namespace App\Security;

class CsrfToken
{
    const TOKEN_LENGTH = 32;
    const SESSION_KEY = 'csrf_token';

    /**
     * Generate and store a CSRF token in the session
     */
    public static function generate(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(self::TOKEN_LENGTH));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Get the current CSRF token from session
     */
    public static function getToken(): ?string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    /**
     * Validate a CSRF token
     */
    public static function validate(?string $token): bool
    {
        if (empty($token) || empty(self::getToken())) {
            return false;
        }

        return hash_equals(self::getToken(), $token);
    }
}
