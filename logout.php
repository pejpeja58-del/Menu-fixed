<?php

require __DIR__ . '/../includes/auth.php';

require_login();

if (!is_post()) {
    redirect('index.php');
}
verify_csrf();

$_SESSION = [];

$cookie = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $cookie['path'],
    'domain'   => $cookie['domain'],
    'secure'   => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'],
]);

session_destroy();
redirect('login.php?dalja=1');
