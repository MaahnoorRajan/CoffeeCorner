<?php
require __DIR__ . '/../includes/app.php';
verify_post();
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', ['expires' => 1, 'path' => $cookie['path'], 'domain' => $cookie['domain'],
    'secure' => $cookie['secure'], 'httponly' => $cookie['httponly'], 'samesite' => $cookie['samesite']]);
session_destroy();
go('index.php');
