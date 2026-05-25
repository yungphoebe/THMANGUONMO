<?php

// Bắt đầu session
session_start();

require_once 'app/models/ProductModel.php';

// Lấy URL
$url = $_GET['url'] ?? '';

$url = trim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Bỏ project2 ra khỏi URL nếu có
if (!empty($url[0]) && $url[0] === 'project2') {
    array_shift($url);
}

// Xác định controller
$controllerName = !empty($url[0])
    ? ucfirst($url[0]) . 'Controller'
    : 'ProductController';

// Xác định action
$action = !empty($url[1])
    ? $url[1]
    : 'list';

// Các tham số còn lại
$params = array_slice($url, 2);

// Đường dẫn controller
$controllerFile = 'app/controllers/' . $controllerName . '.php';

// Kiểm tra controller
if (!file_exists($controllerFile)) {
    die('Controller not found');
}

require_once $controllerFile;

// Tạo controller
$controller = new $controllerName();

// Kiểm tra action
if (!method_exists($controller, $action)) {
    die('Action not found');
}

// Gọi action kèm tham số
call_user_func_array([$controller, $action], $params);

?>