<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// очищаем массив сессии
$_SESSION = [];

// уничтожаем сессию на сервере
session_destroy();

// редирект на страницу логина
header("Location: /login");
exit;
