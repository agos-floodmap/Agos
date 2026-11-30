<?php

if (session_status() === PHP_SESSION_NONE) { session_start(); }

/** Escape output safely for HTML contexts. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Return the currently authenticated user session, or null. */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Check whether a user session is active. */
function isLoggedIn(): bool
{
    return !empty($_SESSION['user']);
}

/** Redirect to a URL and terminate execution. */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}

function csrfValid(?string $token): bool
{
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function requireLogin(string $basePath = '../'): array
{
    $user = currentUser();
    if ($user === null) {
        redirect($basePath . 'index.php');
    }
    return $user;
}

/** Map a status label to its shared CSS badge class. */
function statusBadgeClass(string $status): string
{
    return match ($status) {
        'Full', 'Affected', 'Rejected' => 'st-high',
        'Nearly Full', 'pending'       => 'st-pending',
        'Verified', 'Sent'             => 'st-verified',
        default                        => 'st-low',
    };
}
