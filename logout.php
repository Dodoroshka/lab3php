<?php

session_start();

require_once 'db.php';

// Удаляем токен пользователя из базы данных
if (isset($_SESSION['user_id'])) {

    $sql = "UPDATE users
            SET remember_token = NULL
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $_SESSION['user_id']
    ]);
}

// Удаляем cookie
setcookie('remember_token', '', [
    'expires' => time() - 3600,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Завершаем сессию
session_unset();
session_destroy();

// Возвращаем пользователя на страницу входа
header('Location: index.php');
exit;

?>