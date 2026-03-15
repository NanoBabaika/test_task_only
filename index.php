<?php
include './config/config.php';
include './config/db_config.php';

// старт сессии
session_start();

// собираем путь
$requestUri = $_SERVER['REQUEST_URI'];
$route = parse_url($requestUri, PHP_URL_PATH);

// Карта маршрутов
$routes = [
    '/'         => 'views/profile.php',       
    '/login'    => 'views/login.php',
    '/registration' => 'views/registration.php',
    '/logout'   => 'functions/logout.php'
];


if (array_key_exists($route, $routes)) {
    $filePath = ROOT_PATH . '/' . $routes[$route];
    
    if (file_exists($filePath)) {
        require_once $filePath;
    } else {
        echo "Ошибка: Файл модуля {$routes[$route]} не найден!";
    }
} else {
    http_response_code(404);
    include ROOT_PATH . '/templates/404.tpl';
}
  
