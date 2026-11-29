<?php
session_start();
require_once 'db.php';
// Проверяем, есть ли активная сессия
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {

    $token = $_COOKIE['remember_token'];

    $tokenHash = hash('sha256', $token);

    $sql = "SELECT * FROM users WHERE remember_token = :token";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':token' => $tokenHash
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];

    }
}
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if ($login === '' || $password === '') {

        $message = 'Заполните все поля!';

    } else {

        $sql = "SELECT * FROM users WHERE login = :login";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':login' => $login
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['login'] = $user['login'];

    $token = bin2hex(random_bytes(32));

    $tokenHash = hash('sha256', $token);

    $sql = "UPDATE users
            SET remember_token = :token
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':token' => $tokenHash,
        ':id' => $user['id']
    ]);

    setcookie('remember_token', $token, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    $message = 'Вы успешно вошли в систему!';

        } else {

            $message = 'Неверный логин или пароль!';

        }
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
</head>
<body style="
    background-color: <?= htmlspecialchars($_COOKIE['background_color'] ?? '#ffffff') ?>;
    color: <?= htmlspecialchars($_COOKIE['font_color'] ?? '#000000') ?>;
">

<?php if (isset($_SESSION['user_id'])): ?>

    <h1>Добро пожаловать, <?= htmlspecialchars($_SESSION['login']) ?>!</h1>

    <p>Вы успешно вошли в систему!</p>

    <p><a href="settings.php">Настройки оформления</a></p>

    <form action="logout.php" method="POST">
        <button type="submit">Выйти</button>
    </form>

<?php else: ?>

    <h1>Вход в систему</h1>

    <form method="POST">

        <label>Логин:</label><br>
        <input type="text" name="login" required><br><br>

        <label>Пароль:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Войти</button>

    </form>

    <p><?= htmlspecialchars($message) ?></p>

<?php endif; ?>

</body>
</html>