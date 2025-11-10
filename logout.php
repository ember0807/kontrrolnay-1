<?php
session_start();

$user_id = $_SESSION['user_id'] ?? null;

// 1. Удаление файла (если user_id известен)
if ($user_id) {
    $file_path = 'users/' . $user_id . '.txt';
    if (file_exists($file_path)) {
        unlink($file_path); // Удаляем файл
    }
}

// 2. Удаление переменных сессии
$_SESSION = array();

// 3. Удаление куки сессии
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Уничтожение сессии на сервере
session_destroy();

// Редирект на страницу входа
header('Location: login.php?error=' . urlencode("Вы успешно вышли из системы."));
exit();
?>