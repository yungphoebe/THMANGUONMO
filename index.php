<?php

session_start();

require_once 'app/helpers/SessionHelper.php';

// Lấy URL
$url = $_GET['url'] ?? '';

// Xử lý URL
$url = trim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Bỏ "THMANGUONMO" khỏi URL nếu có
if (!empty($url[0]) && $url[0] === 'THMANGUONMO') {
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

// Lấy tham số còn lại
$params = array_slice($url, 2);

// Đường dẫn controller
$controllerFile = 'app/controllers/' . $controllerName . '.php';

// Kiểm tra controller tồn tại
if (!file_exists($controllerFile)) {
    die('Controller not found: ' . $controllerName);
}

// Include controller
require_once $controllerFile;

// Tạo controller
$controller = new $controllerName();

// Kiểm tra action tồn tại
if (!method_exists($controller, $action)) {
    die('Action not found: ' . $action);
}

// Gọi action
call_user_func_array([$controller, $action], $params);

?>