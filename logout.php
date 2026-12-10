<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';
$_SESSION = [];
$params = session_get_cookie_params();
if (ini_get('session.use_cookies')) {
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
header('Location: ' . BASE_URL . '/login.php');
exit;
