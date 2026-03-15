<?php

// ищем пользователя по id
function findByID($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    
    $stmt->execute([$id]);
    
    return $stmt->fetch();
}

function hasChanges($postData, $userData) {
    // Проверяем текстовые поля
    if (trim($postData['name']) !== $userData['username']) return true;
    if (trim($postData['email']) !== $userData['email']) return true;
    if (trim($postData['phone']) !== $userData['phone']) return true;

    // Проверяем пароль: если поле не пустое 
    if (!empty($postData['password'])) return true;

    // Вернем false если изменений нет
    return false;  
}


function updateUserData($pdo, $userId, $data) {
    // Собираем поля для обновления
    $sql = "UPDATE users SET username = ?, email = ?, phone = ?";
    $params = [trim($data['name']), trim($data['email']), trim($data['phone'])];

    // Если пароль заполнен — добавляем его в запрос
    if (!empty($data['password'])) {
        $sql .= ", password_hash = ?";
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }

    $sql .= " WHERE id = ?";
    $params[] = $userId;

    $stmt = $pdo->prepare($sql);
    return $stmt->execute($params);
}

function validateProfile($username, $email, $phone, $password, $confirm, &$errors) {
    $errors = [];

    // валидация логина, email и телефона
    if (empty($username)) $errors[] = 'Имя не может быть пустым';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email';
    if (empty($phone)) $errors[] = 'Телефон не может быть пустым';

    // пароль проверяем только если он не пустой
    if (!empty($password)) {
        if (strlen($password) < 10) {
            $errors[] = 'Новый пароль должен быть не менее 10 символов';
        }
        if ($password !== $confirm) {
            $errors[] = 'Пароли не совпадают';
        }
    }

    return empty($errors);
}
 