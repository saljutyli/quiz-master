<?php
// Shared session helpers. Include this at the very top of every page,
// before any HTML is printed, so redirects keep working.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function is_coach(): bool
{
    return ($_SESSION['role'] ?? '') === 'coach';
}

// Send guests to the login page.
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

// Only coaches may open the dashboard and the management pages.
function require_coach(): void
{
    require_login();
    if (!is_coach()) {
        header('Location: home.php');
        exit();
    }
}

// Escape text before printing it in HTML.
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
