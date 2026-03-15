<?php

require './functions/helpers.php';
include './config/db_config.php';
require './functions/profile_func.php';


// если в сессии не записан id отправляем пользователяи на страницу логина
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

// сообщения с ошибками
$errors = [];
// успешные сообщения
$success_messages = [];

$userID = $_SESSION['user_id'];

// Находим данные пользователя в БД и отображем на странице
$user = findByID($pdo, $userID);

if (isset($_POST['save_changes'])) {

    $username = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // проверяем введенные данные
    if (validateProfile($username, $email, $phone, $password, $confirm, $errors)) {
        
        // Проверяем, есть ли изменения
        if (hasChanges($_POST, $user)) {
            
            // Обновляем
            if (updateUserData($pdo, $userID, $_POST)) {
                $success_messages[] = "Данные успешно обновлены!";
                //обновляем данные в $user, чтобы в форме сразу были новые значения
                $user = findByID($pdo, $userID); 
            } else {
                $errors[] = "Ошибка при обновлении базы данных.";
            }
            
        } else {
            $errors[] = "Вы не внесли никаких изменений.";
        }
    }
}

require ROOT_PATH . '/templates/profile.tpl';
