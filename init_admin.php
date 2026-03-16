<?php
/**Создание администратора*/

header('Content-Type: text/html; charset=UTF-8');

// Подключаемся к БД
require_once('init.php');

try {
    // Проверяем, есть ли уже администратор
    $stmt = $db->query("SELECT COUNT(*) FROM admins");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        // Создаем первого администратора
        $username = 'admin';
        $password = '123456';
        
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)");
        $stmt->execute([$username, $password_hash]);
        
        echo "<!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Администратор создан</title>
            <style>
                body { font-family: Arial; margin: 50px; background: #f4f4f4; }
                .success { background: #d4edda; padding: 30px; border-radius: 10px; max-width: 500px; margin: 0 auto; }
                h1 { color: #155724; }
                .info { background: #fff; padding: 20px; border-radius: 5px; margin: 20px 0; }
                .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; }
                .btn { background: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block; }
            </style>
        </head>
        <body>
            <div class='success'>
                <h1>✅ Администратор успешно создан!</h1>
                <div class='info'>
                    <p><strong>Логин:</strong> admin</p>
                    <p><strong>Пароль:</strong> 123456</p>
                </div>
                <div class='warning'>
                    <strong>⚠ ВНИМАНИЕ:</strong> Сразу после первого входа измените пароль!
                </div>
                <p style='margin-top: 30px;'>
                    <a href='admin.php' class='btn'>➡️ Перейти в панель администратора</a>
                </p>
            </div>
        </body>
        </html>";
    } else {
        echo "<!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Администратор существует</title>
            <style>
                body { font-family: Arial; margin: 50px; background: #f4f4f4; }
                .info { background: #fff3cd; padding: 30px; border-radius: 10px; max-width: 500px; margin: 0 auto; }
                .btn { background: #007bff; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block; }
            </style>
        </head>
        <body>
            <div class='info'>
                <h1>ℹ Информация</h1>
                <p>Администратор уже существует в системе.</p>
                <p>Логин: admin</p>
                <p><a href='admin.php' class='btn'>➡️ Перейти в панель администратора</a></p>
            </div>
        </body>
        </html>";
    }
    
} catch(PDOException $e) {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 5px;'>";
    echo "<h2 style='color: #721c24;'>Ошибка</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}
?>