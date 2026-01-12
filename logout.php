<?php
session_start();

// 1. Очищаем все переменные сессии
$_SESSION = [];

// 2. Если используется сессионный cookie, удаляем его
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Уничтожаем сессию
session_destroy();

// 4. Перенаправляем пользователя на главную страницу
header('Location: index.php');
exit();
?>
