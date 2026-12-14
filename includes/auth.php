<?php

session_start();

/**
 * Checks if the user is logged in.
 */
function requireLogin(string $loginPath = 'login.php'): void
{
    header('Cache-Control: no-store');

    if (!isset(
        $_SESSION['user_id'],
        $_SESSION['username'],
        $_SESSION['role_id']
    )) {
        header('Location: ' . $loginPath);
        exit;
    }

    if (!in_array((int) $_SESSION['role_id'], [1, 2], true)) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}

/**
 * Checks if the user has the required role.
 */
function requireRole(int $roleId): void
{
    requireLogin('../login.php');

    if ((int) $_SESSION['role_id'] !== $roleId) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}
