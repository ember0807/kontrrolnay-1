<?php
session_start();

// 1. Проверка авторизации
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] !== 1) {
    // Если не авторизован, редирект на форму входа
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$file_path = 'users/' . $user_id . '.txt';
$file_content = 'Файл состояния не найден.';

// 2. Чтение содержимого файла
if (file_exists($file_path)) {
    $content = file_get_contents($file_path);
    // Для безопасного выводаи спользуем htmlspecialchars
    $file_content = nl2br(htmlspecialchars($content)); 
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль</title>
</head>
<body>
    <h1>Привет!</h1>
    <p>ID сессии: **<?= htmlspecialchars(session_id()) ?>**</p>
    
    <h2>Содержимое файла users/<?= htmlspecialchars($user_id) ?>.txt</h2>
    <pre style="border: 1px solid #ccc; padding: 10px; background: #f0f0f0;">
<?= $file_content ?>
    </pre>
    
    <p><a href="logout.php">Выход</a></p>
</body>
</html>