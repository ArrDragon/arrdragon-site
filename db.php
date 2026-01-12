<?php
// Подключение файла конфигурации
require_once 'config.php';

// --- Подключение к базе данных через PDO ---

try {
    // Создаем новый объект PDO для подключения к базе данных
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8", 
        $db_user, 
        $db_pass
    );

    // Устанавливаем режим ошибок PDO на исключения
    // Это означает, что если произойдет ошибка, PDO выбросит исключение
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Если подключение не удалось, выводим сообщение об ошибке и завершаем выполнение скрипта
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
?>