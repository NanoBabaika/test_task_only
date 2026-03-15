<?php

require './functions/helpers.php';
include './config/db_config.php';
require './functions/login_funcs.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['smart-token'] ?? '';

    // капча
    if (!check_captcha($token)) {
        $errors[] = "Подтвердите, что вы не робот.";
    } else {
        //  Ищем пользователя
        $user = getUserByLogin($pdo, $login);

        // Если нашли — проверяем хеш пароля
        if ($user && password_verify($password, $user['password_hash'])) {
            //сохраняем в сессию
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header('Location: /');
            exit;
        } else {
            $errors[] = "Неверный логин или пароль.";
        }
    }
}

require ROOT_PATH . '/templates/login.tpl';
