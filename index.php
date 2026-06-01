<?php

session_start();

require_once 'app/helpers/SessionHelper.php';

// Lấy URL
$url = $_GET['url'] ?? '';

$url = trim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Bỏ "THMANGUONMO" khỏi URL nếu có
if (!empty($url[0]) && $url[0] === 'THMANGUONMO') {
    array_shift($url);
}

// Controller mặc định
$controllerName = !empty($url[0])
    ? ucfirst($url[0]) . 'Controller'
    : 'ProductController';

// Action mặc định
$action = !empty($url[1]) ? $url[1] : 'list';

// File controller
$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . $controllerName);
}

require_once $controllerFile;

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found: ' . $action);
}

$params = array_slice($url, 2);

call_user_func_array([$controller, $action], $params);