<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-top: 15px;
            color: #555;
            font-weight: bold;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76,175,80,0.3);
        }
        .error {
            border: 2px solid #ff4444 !important;
            background-color: #fff8f8;
        }
        .error-message {
            color: #ff4444;
            font-size: 13px;
            margin-top: 5px;
            padding: 5px;
            background-color: #ffe8e8;
            border-radius: 3px;
        }
        .messages {
            margin-bottom: 20px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border: 1px solid #c3e6cb;
        }
        .warning {
            background-color: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border: 1px solid #ffeeba;
        }
        input[type="checkbox"] {
            width: auto;
            margin-right: 10px;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        .btn-submit {
            background-color: #4CAF50;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        .btn-submit:hover {
            background-color: #45a049;
        }
        .user-info {
            background-color: #e3f2fd;
            color: #0d47a1;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
            border: 1px solid #bbdefb;
        }
        .admin-link {
            text-align: center;
            margin-top: 20px;
        }
        .admin-link a {
            color: #666;
            text-decoration: none;
            font-size: 12px;
        }
        .admin-link a:hover {
            color: #333;
            text-decoration: underline;
        }
        .required::after {
            content: " *";
            color: #ff4444;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Регистрация пользователя</h2>
        
        <?php if (!empty($messages)): ?>
            <div class="messages">
                <?php foreach ($messages as $message): ?>
                    <?php echo $message; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <label class="required">ФИО:</label>
            <input type="text" name="fio" <?php if (isset($errors['fio']) && $errors['fio']) echo 'class="error"'; ?> 
                   value="<?php echo htmlspecialchars($values['fio'] ?? ''); ?>" 
                   placeholder="Иванов Иван Иванович" required>

            <label class="required">Email:</label>
            <input type="email" name="email" <?php if (isset($errors['email']) && $errors['email']) echo 'class="error"'; ?> 
                   value="<?php echo htmlspecialchars($values['email'] ?? ''); ?>" 
                   placeholder="ivan@example.com" required>

            <label class="required">Телефон:</label>
            <input type="tel" name="phone" <?php if (isset($errors['phone']) && $errors['phone']) echo 'class="error"'; ?> 
                   value="<?php echo htmlspecialchars($values['phone'] ?? ''); ?>" 
                   placeholder="+7 (999) 123-45-67" required>

            <label class="required">Дата рождения:</label>
            <input type="date" name="birth_date" <?php if (isset($errors['birth_date']) && $errors['birth_date']) echo 'class="error"'; ?> 
                   value="<?php echo htmlspecialchars($values['birth_date'] ?? ''); ?>" required>

            <label class="required">Пол:</label>
            <select name="gender" <?php if (isset($errors['gender']) && $errors['gender']) echo 'class="error"'; ?> required>
                <option value="">Выберите пол</option>
                <option value="male" <?php echo (isset($values['gender']) && $values['gender'] == 'male') ? 'selected' : ''; ?>>Мужской</option>
                <option value="female" <?php echo (isset($values['gender']) && $values['gender'] == 'female') ? 'selected' : ''; ?>>Женский</option>
            </select>

            <label>О себе:</label>
            <textarea name="bio" rows="4" placeholder="Расскажите о себе..."><?php echo htmlspecialchars($values['bio'] ?? ''); ?></textarea>

            <label class="checkbox-label">
                <input type="checkbox" name="checkbox" value="1" 
                       <?php echo (isset($values['checkbox']) && $values['checkbox']) ? 'checked' : ''; ?>>
                <span class="required">Согласие на обработку персональных данных</span>
            </label>

            <?php if (isset($_SESSION) && !empty($_SESSION['login'])): ?>
                <div class="user-info">
                    Вы авторизованы как: <strong><?php echo htmlspecialchars($_SESSION['login']); ?></strong>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-submit">Отправить</button>
        </form>
        
        <div class="admin-link">
            <a href="admin.php">Панель администратора</a>
        </div>
    </div>
</body>
</html>