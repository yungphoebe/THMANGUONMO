<?php

session_start();

require_once 'app/helpers/SessionHelper.php';

// Lấy URL
$url = $_GET['url'] ?? '';

// Xử lý URL
$url = trim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Bỏ THMANGUONMO nếu có
if (!empty($url[0]) && $url[0] === 'THMANGUONMO') {
    array_shift($url);
}

// ================= API ROUTE =================
if (!empty($url[0]) && $url[0] === 'api') {

    $apiName = $url[1] ?? 'product';
    $controllerName = ucfirst($apiName) . 'ApiController';

    $controllerFile = 'app/controllers/' . $controllerName . '.php';

    if (!file_exists($controllerFile)) {
        http_response_code(404);
        echo json_encode(['message' => 'API Controller not found']);
        exit;
    }

    require_once $controllerFile;

    $controller = new $controllerName();

    $method = $_SERVER['REQUEST_METHOD'];
    $id = $url[2] ?? null;

    switch ($method) {
        case 'GET':
            $action = $id ? 'show' : 'index';
            break;

        case 'POST':
            $action = 'store';
            break;

        case 'PUT':
            $action = $id ? 'update' : '';
            break;

        case 'DELETE':
            $action = $id ? 'destroy' : '';
            break;

        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
            exit;
    }

    if (empty($action) || !method_exists($controller, $action)) {
        http_response_code(404);
        echo json_encode(['message' => 'API Action not found']);
        exit;
    }

    if ($id) {
        call_user_func_array([$controller, $action], [$id]);
    } else {
        call_user_func_array([$controller, $action], []);
    }

    exit;
}


$controllerName = !empty($url[0])
    ? ucfirst($url[0]) . 'Controller'
    : 'ProductController';

$action = !empty($url[1])
    ? $url[1]
    : 'list';

$params = array_slice($url, 2);

$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . $controllerName);
}

require_once $controllerFile;

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found: ' . $action);
}

call_user_func_array([$controller, $action], $params);