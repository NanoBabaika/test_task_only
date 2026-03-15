<?php

function getUserByLogin($pdo, $login) {
    // ищем строку, где либо email равен вводу, либо phone равен вводу
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ? LIMIT 1");
    $stmt->execute([$login, $login]);
    return $stmt->fetch();
}
