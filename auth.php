<?php
session_start();

// 1. Проверка CSRF-токена
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || 
    !isset($_POST['csrf_token']) || 
    !isset($_SESSION['csrf_token']) || 
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
) {
    // В случае ошибки CSRF перенаправляем обратно с сообщением
    header('Location: login.php?error=' . urlencode("Ошибка безопасности: Неверный CSRF-токен."));
    exit();
}

// Уничтожаем токен после успешной проверки
unset($_SESSION['csrf_token']);

$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

// 2. Валидация логина с помощью регулярного выражения
// Только латиница и цифры, 3–20 символов
$login_pattern = '/^[a-zA-Z0-9]{3,20}$/';
if (preg_match($login_pattern, $login) === 0) {
    header('Location: login.php?error=' . urlencode("Ошибка: Неверный формат логина. Используйте латиницу и цифры, 3-20 символов."));
    exit();
}

// 3. Проверка учетных данных
$valid_login = 'marina';
$valid_password = '123123';

if ($login === $valid_login && $password === $valid_password) {
    $user_id = 1;

    // A. Сохраняем в СЕССИЮ
    $_SESSION['user_id'] = $user_id;

    // B. Сохраняем в ФАЙЛ
    $user_dir = 'users';
    if (!is_dir($user_dir)) {
        mkdir($user_dir, 0777, true);
    }
    $file_path = $user_dir . '/' . $user_id . '.txt';
    
    if (file_put_contents($file_path, "logged_in=1\n") === false) {
        die("Ошибка: Не удалось записать файл состояния.");
    }

    // Успешный вход
    header('Location: profile.php');
    exit();
} else {
    // Неверные логин/пароль
    header('Location: login.php?error=' . urlencode("Неверный логин или пароль."));
    exit();
}
?>