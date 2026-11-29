<?php

require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if ($login === '' || $password === '') {

        $message = 'Заполните все поля!';

    } else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {

            $sql = "INSERT INTO users (login, password)
                    VALUES (:login, :password)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':login' => $login,
                ':password' => $passwordHash
            ]);

            $message = 'Регистрация прошла успешно!';

        } catch (PDOException $e) {

            $message = 'Ошибка регистрации. Возможно, такой логин уже существует.';

        }
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
</head>
<body>

    <h1>Регистрация</h1>

    <form method="POST">

        <label>Логин:</label><br>
        <input type="text" name="login" required><br><br>

        <label>Пароль:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Зарегистрироваться</button>

    </form>

    <p><?= htmlspecialchars($message) ?></p>

</body>
</html>
