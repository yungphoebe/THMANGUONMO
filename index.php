<?php

<<<<<<< HEAD
session_start();

require_once 'app/helpers/SessionHelper.php';
=======
// Bắt đầu session
session_start();

require_once 'app/models/ProductModel.php';
>>>>>>> origin/bai2

// Lấy URL
$url = $_GET['url'] ?? '';

$url = trim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Bỏ "THMANGUONMO" khỏi URL nếu có
if (!empty($url[0]) && $url[0] === 'THMANGUONMO') {
    array_shift($url);
}

<<<<<<< HEAD
// Controller mặc định
=======
// Xác định controller
>>>>>>> origin/bai2
$controllerName = !empty($url[0])
    ? ucfirst($url[0]) . 'Controller'
    : 'ProductController';

<<<<<<< HEAD
// Action mặc định
$action = !empty($url[1]) ? $url[1] : 'list';

// File controller
$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . $controllerName);
=======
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
>>>>>>> origin/bai2
}

require_once $controllerFile;

<<<<<<< HEAD
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found: ' . $action);
}

$params = array_slice($url, 2);

call_user_func_array([$controller, $action], $params);
=======
// Tạo controller
$controller = new $controllerName();

// Kiểm tra action
if (!method_exists($controller, $action)) {
    die('Action not found');
}

// Gọi action kèm tham số
call_user_func_array([$controller, $action], $params);

?>
>>>>>>> origin/bai2
