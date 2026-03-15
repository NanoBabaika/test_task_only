<?php

require './functions/helpers.php';
include './config/db_config.php';
require './functions/registration_funcs.php';

$errors = [];

if(isset($_POST['submit'])) {
    // Данные из формы
    $username = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Валидация данных
    if(validateRegistration($username, $email, $phone, $password, $confirm, $errors)) {
        
        // Проверяем наличие данных в БД
        $dbErrors = checkUserUniqueness($pdo, $username, $email, $phone);        
        
        // Если ошибок нет регистрируем
        if (empty($dbErrors)) {
            $userId = createUser($pdo, $username, $phone, $email, $password);

            if($userId) { 
                // Записываем id новго пользователя в  SESSION
                $_SESSION['user_id'] = $userId;
                // Если регистрация успешна перенаправляем пользователя на страницу профиля
                header('Location: /');
                exit;
            } else {
                $errors[] = "Во время регистрации пользователя произошла ошибка";
            }

        } else {
            // Склеиваем ошибки валидации и ошибки из БД
            $errors = array_merge($errors, $dbErrors);
        }
 

    } else {
        p($errors);     
    }

}

require ROOT_PATH . '/templates/registration.tpl';
