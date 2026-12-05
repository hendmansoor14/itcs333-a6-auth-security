<?php
declare(strict_types=1);


 // ITCS333 A6 — CSRF token helpers.
 
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_validate(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $sessionToken = $_SESSION['csrf_token'] ?? null;

    if (!is_string($sessionToken) || $token === null || $token === '') {
        return false;
    }

    return hash_equals($sessionToken, $token);
}
