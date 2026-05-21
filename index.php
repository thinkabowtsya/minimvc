<?php
define('BASE_PATH', __DIR__);

$url = $_GET['url'] ?? 'user/index';
$url = trim($url, '/');


$segments = explode('/', $url);

$controllerName = $segments[0] ?? 'user';
$methodName     = $segments[1] ?? 'index';

switch ($controllerName) {
    case 'user':
        require_once __DIR__ . '/app/controllers/UserController.php';
        $controller = new UserController();
        break;

    default:
        die('Controller tidak ditemukan');
}

if (!method_exists($controller, $methodName)) {
    die('Method tidak ditemukan');
}

$controller->$methodName();