<?php
/** Файл для инициализации базы данных */

header('Content-Type: text/html; charset=UTF-8');

// Параметры подключения к БД
$db_user = 'u82663';
$db_pass = '6718603';
$db_name = 'u82663';
$db_host = 'localhost';

try {
    // Подключаемся к БД
    $db = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Создаем таблицу users
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        login VARCHAR(50) UNIQUE,
        pass_hash VARCHAR(255),
        fio VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(20),
        birth_date DATE,
        gender ENUM('male', 'female'),
        bio TEXT,
        checkbox TINYINT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
    
    $db->exec($sql);
    echo "✓ Таблица users готова<br>";
    
    // Проверяем, есть ли таблица admins
    try {
        $db->query("SELECT 1 FROM admins LIMIT 1");
        echo "✓ Таблица admins уже существует<br>";
    } catch(PDOException $e) {
        // Создаем таблицу admins
        $sql = "CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
        $db->exec($sql);
        echo "✓ Таблица admins создана<br>";
    }
    
    echo "<br><strong style='color: green;'>✅ База данных готова к работе!</strong>";
    echo "<br><br>➡️ Далее запустите <a href='init_admin.php'>init_admin.php</a> для создания администратора";
    
} catch(PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>