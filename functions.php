<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function clean_text(?string $value, int $maxLength = 100): string
{
    $value = trim($value ?? '');
    $value = preg_replace('/\s+/', ' ', $value);
    return mb_substr($value, 0, $maxLength);
}

function is_valid_name(string $value): bool
{
    return (bool) preg_match("/^[\p{L}\s'-]{2,100}$/u", $value);
}

function is_logged_in(): bool
{
    return isset($_SESSION['utilisateur_id']);
}

function current_user_name(): string
{
    return $_SESSION['utilisateur_prenom'] ?? $_SESSION['utilisateur_nom'] ?? 'utilisateur';
}
?>