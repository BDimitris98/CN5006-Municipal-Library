<?php

session_start();

$token = $_POST['logout_token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !is_string($token)
    || empty($_SESSION['logout_token'])
    || !hash_equals($_SESSION['logout_token'], $token)) {

    http_response_code(403);
    exit('Forbidden Action');
}

$_SESSION = [];

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: index.php');
exit;
