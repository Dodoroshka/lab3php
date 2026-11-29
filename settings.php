<?php

session_start();

require_once 'db.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Получаем настройки пользователя
$sql = "SELECT background_color, font_color
        FROM users
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $_SESSION['user_id']
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

$message = '';

// Сохраняем новые настройки
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $backgroundColor = $_POST['background_color'];
    $fontColor = $_POST['font_color'];

    $sql = "UPDATE users
            SET background_color = :background_color,
                font_color = :font_color
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':background_color' => $backgroundColor,
        ':font_color' => $fontColor,
        ':id' => $_SESSION['user_id']
    ]);

    // Сохраняем настройки в cookie
    setcookie('background_color', $backgroundColor, time() + 30 * 24 * 60 * 60, '/');
    setcookie('font_color', $fontColor, time() + 30 * 24 * 60 * 60, '/');

    $user['background_color'] = $backgroundColor;
    $user['font_color'] = $fontColor;

    $message = 'Настройки успешно сохранены!';
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Настройки</title>
</head>

<body style="
    background-color: <?= htmlspecialchars($user['background_color']) ?>;
    color: <?= htmlspecialchars($user['font_color']) ?>;
">

    <h1>Настройки оформления</h1>

    <form method="POST">

        <label>Цвет фона:</label><br>
        <input
            type="color"
            name="background_color"
            value="<?= htmlspecialchars($user['background_color']) ?>"
        ><br><br>

        <label>Цвет текста:</label><br>
        <input
            type="color"
            name="font_color"
            value="<?= htmlspecialchars($user['font_color']) ?>"
        ><br><br>

        <button type="submit">Сохранить настройки</button>

    </form>

    <p><?= htmlspecialchars($message) ?></p>

    <a href="index.php">Вернуться на главную</a>

</body>
</html>