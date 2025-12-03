<?php
session_start(); // Khởi tạo Session [cite: 98]

// Tự động load các file class cần thiết
require_once 'config/Database.php';
require_once 'models/User.php';
// require_once 'models/Course.php'; (Mở chú thích khi đã tạo file)

// Lấy tham số controller và action từ URL (VD: index.php?controller=auth&action=login)
$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$actionName = isset($_GET['action']) ? $_GET['action'] : 'index';

// Chuẩn hóa tên file Controller (VD: auth -> AuthController)
$controllerClass = ucfirst($controllerName) . 'Controller';
$controllerPath = "controllers/" . $controllerClass . ".php";

// Kiểm tra file controller có tồn tại không
if (file_exists($controllerPath)) {
    require_once $controllerPath;
    $controller = new $controllerClass();
    
    // Kiểm tra method trong controller
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        echo "Action '$actionName' không tồn tại.";
    }
} else {
    echo "Controller '$controllerName' không tồn tại.";
}
?>