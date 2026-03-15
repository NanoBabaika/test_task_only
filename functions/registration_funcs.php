<?php

//  валидация данных
function validateRegistration($username, $email, $phone, $password, $confirm, &$errors) {
    // Проверки
    // Логин
    if (empty($username)) {
        $errors[] = 'Логин не может быть пустым';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Логин должен быть не менее 3 символов';
    } 
    // Email
    if (empty($email)) {
        $errors[] = 'Email не может быть пустым';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email';
    }

    // Пароль
    if (empty($password)) {
        $errors[] = 'Пароль не может быть пустым';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Пароль должен содержать минимум 8 символов';
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors[] = 'Пароль должен содержать хотя бы одну букву и одну цифру';
    }

    // Подтверждение
    if ($password !== $confirm) {
        $errors[] = 'Пароли не совпадают';
    }

    return empty($errors);
}

// Проверка наличия данных в БД
function checkUserUniqueness($db, $username, $email, $phone) {
    $errors = [];

    //  Готовим запрос 
    $stmt = $db->prepare("
        SELECT 
            (SELECT 1 FROM users WHERE username = ?) as user_exists,
            (SELECT 1 FROM users WHERE email = ?) as email_exists,
            (SELECT 1 FROM users WHERE phone = ?) as phone_exists
    ");

    $stmt->execute([$username, $email, $phone]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // проверяем наличие телефона почты логина в БД
    if ($result) {
        if ($result['user_exists']) {
            $errors[] = "Пользователь с таким логином уже зарегистрирован";
        }
        if ($result['email_exists']) {
            $errors[] = "Пользователь с такой почтой уже зарегистрирован";
        }
        if ($result['phone_exists']) {
            $errors[] = "Пользователь с таким телефоном уже зарегистрирован";
        }
    }

    // возвращаем массив
    return $errors;  
}

// Регистрация пользователя
function createUser ($pdo, $username, $phone, $email, $password) {
    //  Хэшируем пароль
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    //  Готовим запрос 
    $stmt = $pdo->prepare("INSERT INTO users (username, phone, email, password_hash) VALUES (?, ?, ?, ?)");
    
    //  Выполняем и сразу передаем данные в массиве
    $success = $stmt->execute([$username, $phone, $email, $hash]);

    // Возвращаем id нового пользователя или false
    return $success ? $pdo->lastInsertId() : false;
}
