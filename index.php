<?php

$url = $_GET['url'] ?? '';

$url = trim($url, '/');
$url = explode('/', $url);

// Bỏ project2 ra khỏi URL nếu có
if (!empty($url[0]) && $url[0] === 'project2') {
    array_shift($url);
}

$controllerName = !empty($url[0]) ? ucfirst($url[0]) . 'Controller' : 'ProductController';
$action = $url[1] ?? 'list';
$id = $url[2] ?? null;

$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    $controller = new $controllerName();

    if (method_exists($controller, $action)) {
        if ($id !== null) {
            $controller->$action($id);
        } else {
            $controller->$action();
        }
    } else {
        echo "Action not found";
    }
} else {
    echo "Controller not found";
}
?>