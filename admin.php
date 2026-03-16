<?php
/** Страница администратора с HTTP-авторизацией */

header('Content-Type: text/html; charset=UTF-8');

// Параметры подключения к БД
$db_user = 'u82663';
$db_pass = '6718603';
$db_name = 'u82663';
$db_host = 'localhost';

// Подключение к БД
try {
    $db = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die('Ошибка подключения к БД: ' . $e->getMessage());
}

// Функция для запроса авторизации
function ask_for_auth() {
    header('HTTP/1.1 401 Unauthorized');
    header('WWW-Authenticate: Basic realm="Admin area"');
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Требуется авторизация</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 50px;
                background: #f4f4f4;
                text-align: center;
            }
            .error-box {
                background: #f8d7da;
                color: #721c24;
                padding: 30px;
                border-radius: 10px;
                max-width: 500px;
                margin: 0 auto;
            }
        </style>
    </head>
    <body>
        <div class="error-box">
            <h1>401 Требуется авторизация</h1>
            <p>Для доступа в панель администратора введите логин и пароль.</p>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Проверяем HTTP-авторизацию
if (empty($_SERVER['PHP_AUTH_USER']) || empty($_SERVER['PHP_AUTH_PW'])) {
    ask_for_auth();
}

// Ищем администратора в БД
try {
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$_SERVER['PHP_AUTH_USER']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin || !password_verify($_SERVER['PHP_AUTH_PW'], $admin['password_hash'])) {
        ask_for_auth();
    }
} catch(PDOException $e) {
    die('Ошибка БД: ' . $e->getMessage());
}

// Обработка действий
$message = '';

// Удаление записи
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $message = '<div class="success">Запись успешно удалена!</div>';
    } catch(PDOException $e) {
        $message = '<div class="error">Ошибка при удалении</div>';
    }
}

// Обновление записи
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $fio = $_POST['fio'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    $bio = $_POST['bio'] ?? '';
    
    try {
        $stmt = $db->prepare("UPDATE users SET fio = ?, email = ?, phone = ?, birth_date = ?, gender = ?, bio = ? WHERE id = ?");
        $stmt->execute([$fio, $email, $phone, $birth_date, $gender, $bio, $id]);
        $message = '<div class="success">Запись успешно обновлена!</div>';
    } catch(PDOException $e) {
        $message = '<div class="error">Ошибка при обновлении</div>';
    }
}

// Получаем всех пользователей
try {
    $users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $users = [];
}

// Статистика
try {
    $stats = $db->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN gender = 'male' THEN 1 ELSE 0 END) as male_count,
            SUM(CASE WHEN gender = 'female' THEN 1 ELSE 0 END) as female_count
        FROM users
    ")->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $stats = ['total' => 0, 'male_count' => 0, 'female_count' => 0];
}

// Выход
if (isset($_GET['logout'])) {
    header('HTTP/1.1 401 Unauthorized');
    header('WWW-Authenticate: Basic realm="Admin area"');
    echo '<script>window.location.href = "admin.php";</script>';
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            color: #1a73e8;
            font-size: 24px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #1a73e8;
        }
        .messages {
            margin-bottom: 20px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #1a73e8;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            margin: 0 3px;
            display: inline-block;
            transition: opacity 0.3s;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-save {
            background: #28a745;
            color: white;
            padding: 10px 20px;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
        }
        .edit-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .edit-form h3 {
            margin-bottom: 15px;
            color: #333;
        }
        .edit-form label {
            display: block;
            margin-top: 10px;
            color: #555;
            font-weight: bold;
        }
        .edit-form input,
        .edit-form select,
        .edit-form textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        .no-data {
            text-align: center;
            color: #999;
            padding: 40px;
        }
        .back-link {
            margin-top: 20px;
            text-align: center;
        }
        .back-link a {
            color: #1a73e8;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👨‍💼 Панель администратора</h1>
            <a href="?logout=1" class="logout-btn" onclick="return confirm('Выйти из панели администратора?');">Выйти</a>
        </div>
        
        <?php echo $message; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Всего пользователей</h3>
                <div class="stat-number"><?php echo $stats['total']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Мужчины</h3>
                <div class="stat-number"><?php echo $stats['male_count']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Женщины</h3>
                <div class="stat-number"><?php echo $stats['female_count']; ?></div>
            </div>
        </div>
        
        <?php if (isset($_GET['edit'])): 
            $edit_id = (int)$_GET['edit'];
            $edit_user = null;
            foreach ($users as $user) {
                if ($user['id'] == $edit_id) {
                    $edit_user = $user;
                    break;
                }
            }
            if ($edit_user):
        ?>
        <div class="edit-form">
            <h3>✏️ Редактирование пользователя #<?php echo $edit_id; ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                
                <label>ФИО:</label>
                <input type="text" name="fio" value="<?php echo htmlspecialchars($edit_user['fio']); ?>" required>
                
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($edit_user['email']); ?>" required>
                
                <label>Телефон:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($edit_user['phone']); ?>" required>
                
                <label>Дата рождения:</label>
                <input type="date" name="birth_date" value="<?php echo $edit_user['birth_date']; ?>" required>
                
                <label>Пол:</label>
                <select name="gender" required>
                    <option value="male" <?php echo $edit_user['gender'] == 'male' ? 'selected' : ''; ?>>Мужской</option>
                    <option value="female" <?php echo $edit_user['gender'] == 'female' ? 'selected' : ''; ?>>Женский</option>
                </select>
                
                <label>О себе:</label>
                <textarea name="bio" rows="4"><?php echo htmlspecialchars($edit_user['bio'] ?? ''); ?></textarea>
                
                <div class="form-actions">
                    <button type="submit" name="update" class="btn btn-save">💾 Сохранить</button>
                    <a href="admin.php" class="btn btn-cancel">✖ Отмена</a>
                </div>
            </form>
        </div>
        <?php endif; endif; ?>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Логин</th>
                        <th>ФИО</th>
                        <th>Email</th>
                        <th>Телефон</th>
                        <th>Дата рождения</th>
                        <th>Пол</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="9" class="no-data">Нет зарегистрированных пользователей</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['login'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($user['fio']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo $user['birth_date']; ?></td>
                            <td><?php echo $user['gender'] == 'male' ? '👨 Мужской' : '👩 Женский'; ?></td>
                            <td><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="?edit=<?php echo $user['id']; ?>" class="btn btn-edit">✏️ Ред.</a>
                                <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-delete" onclick="return confirm('Удалить пользователя <?php echo htmlspecialchars($user['fio']); ?>?');">🗑️ Удал.</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="back-link">
            <a href="./">← Вернуться на главную страницу</a>
        </div>
    </div>
</body>
</html>