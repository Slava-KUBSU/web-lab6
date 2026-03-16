<?php
/** Главная страница с формой*/

header('Content-Type: text/html; charset=UTF-8');

// Параметры подключения к БД
$db_user = 'u82663';
$db_pass = '6718603';
$db_name = 'u82663';
$db_host = 'localhost';

// Функция для генерации логина и пароля
function generateCredentials() {
    $login = 'user_' . substr(md5(uniqid()), 0, 8);
    $pass = substr(md5(uniqid()), 0, 10);
    return ['login' => $login, 'pass' => $pass];
}

// Подключение к БД
try {
    $db = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die('Ошибка подключения к БД: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $messages = array();
    
    // Сообщение об успешном сохранении
    if (!empty($_COOKIE['save'])) {
        setcookie('save', '', 100000);
        setcookie('login', '', 100000);
        setcookie('pass', '', 100000);
        
        $messages[] = '<div class="success">Спасибо, результаты сохранены.</div>';
        
        if (!empty($_COOKIE['pass'])) {
            $messages[] = sprintf('<div class="warning">Вы можете <a href="login.php">войти</a> с логином <strong>%s</strong> и паролем <strong>%s</strong> для изменения данных.</div>',
                strip_tags($_COOKIE['login']),
                strip_tags($_COOKIE['pass']));
        }
    }
    
    // Массив для ошибок
    $errors = array();
    $errors['fio'] = !empty($_COOKIE['fio_error']);
    $errors['email'] = !empty($_COOKIE['email_error']);
    $errors['phone'] = !empty($_COOKIE['phone_error']);
    $errors['birth_date'] = !empty($_COOKIE['birth_date_error']);
    $errors['gender'] = !empty($_COOKIE['gender_error']);
    $errors['checkbox'] = !empty($_COOKIE['checkbox_error']);
    
    // Сообщения об ошибках
    if ($errors['fio']) {
        setcookie('fio_error', '', 100000);
        $messages[] = '<div class="error-message">Заполните ФИО.</div>';
    }
    if ($errors['email']) {
        setcookie('email_error', '', 100000);
        $messages[] = '<div class="error-message">Введите корректный email.</div>';
    }
    if ($errors['phone']) {
        setcookie('phone_error', '', 100000);
        $messages[] = '<div class="error-message">Введите корректный телефон.</div>';
    }
    if ($errors['birth_date']) {
        setcookie('birth_date_error', '', 100000);
        $messages[] = '<div class="error-message">Введите дату рождения.</div>';
    }
    if ($errors['gender']) {
        setcookie('gender_error', '', 100000);
        $messages[] = '<div class="error-message">Выберите пол.</div>';
    }
    if ($errors['checkbox']) {
        setcookie('checkbox_error', '', 100000);
        $messages[] = '<div class="error-message">Необходимо согласие на обработку данных.</div>';
    }
    
    // Значения полей из Cookies
    $values = array();
    $values['fio'] = empty($_COOKIE['fio_value']) ? '' : $_COOKIE['fio_value'];
    $values['email'] = empty($_COOKIE['email_value']) ? '' : $_COOKIE['email_value'];
    $values['phone'] = empty($_COOKIE['phone_value']) ? '' : $_COOKIE['phone_value'];
    $values['birth_date'] = empty($_COOKIE['birth_date_value']) ? '' : $_COOKIE['birth_date_value'];
    $values['gender'] = empty($_COOKIE['gender_value']) ? '' : $_COOKIE['gender_value'];
    $values['bio'] = empty($_COOKIE['bio_value']) ? '' : $_COOKIE['bio_value'];
    $values['checkbox'] = empty($_COOKIE['checkbox_value']) ? '' : $_COOKIE['checkbox_value'];
    
    // Если пользователь авторизован, загружаем данные из БД
    if (empty($errors) && !empty($_COOKIE[session_name()]) && session_start() && !empty($_SESSION['login'])) {
        try {
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['uid']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                $values['fio'] = $user['fio'];
                $values['email'] = $user['email'];
                $values['phone'] = $user['phone'];
                $values['birth_date'] = $user['birth_date'];
                $values['gender'] = $user['gender'];
                $values['bio'] = $user['bio'];
                $values['checkbox'] = $user['checkbox'];
            }
        } catch(PDOException $e) {
            $messages[] = '<div class="error-message">Ошибка загрузки данных: ' . $e->getMessage() . '</div>';
        }
    }
    
    include('form.php');
} 
else {
    // Обработка POST запроса
    $errors = FALSE;
    
    // Валидация полей
    if (empty($_POST['fio'])) {
        setcookie('fio_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('fio_value', $_POST['fio'], time() + 30 * 24 * 60 * 60);
    }
    
    if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        setcookie('email_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('email_value', $_POST['email'], time() + 30 * 24 * 60 * 60);
    }
    
    if (empty($_POST['phone'])) {
        setcookie('phone_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('phone_value', $_POST['phone'], time() + 30 * 24 * 60 * 60);
    }
    
    if (empty($_POST['birth_date'])) {
        setcookie('birth_date_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('birth_date_value', $_POST['birth_date'], time() + 30 * 24 * 60 * 60);
    }
    
    if (empty($_POST['gender'])) {
        setcookie('gender_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('gender_value', $_POST['gender'], time() + 30 * 24 * 60 * 60);
    }
    
    if (!empty($_POST['bio'])) {
        setcookie('bio_value', $_POST['bio'], time() + 30 * 24 * 60 * 60);
    }
    
    if (empty($_POST['checkbox'])) {
        setcookie('checkbox_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('checkbox_value', '1', time() + 30 * 24 * 60 * 60);
    }
    
    if ($errors) {
        header('Location: index.php');
        exit();
    } else {
        // Удаляем все ошибки
        setcookie('fio_error', '', 100000);
        setcookie('email_error', '', 100000);
        setcookie('phone_error', '', 100000);
        setcookie('birth_date_error', '', 100000);
        setcookie('gender_error', '', 100000);
        setcookie('checkbox_error', '', 100000);
    }
    
    // Проверяем авторизацию
    session_start();
    $is_authorized = !empty($_SESSION['login']);
    
    if ($is_authorized) {
        // Обновляем данные существующего пользователя
        try {
            $stmt = $db->prepare("UPDATE users SET fio = ?, email = ?, phone = ?, birth_date = ?, gender = ?, bio = ?, checkbox = ? WHERE id = ?");
            $stmt->execute([
                $_POST['fio'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['birth_date'],
                $_POST['gender'],
                $_POST['bio'] ?? '',
                isset($_POST['checkbox']) ? 1 : 0,
                $_SESSION['uid']
            ]);
        } catch(PDOException $e) {
            error_log('Update error: ' . $e->getMessage());
        }
    } else {
        // Генерируем логин и пароль для нового пользователя
        $creds = generateCredentials();
        $login = $creds['login'];
        $pass = $creds['pass'];
        $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
        
        // Сохраняем в Cookies
        setcookie('login', $login, time() + 30 * 24 * 60 * 60);
        setcookie('pass', $pass, time() + 30 * 24 * 60 * 60);
        
        // Сохраняем в БД
        try {
            $stmt = $db->prepare("INSERT INTO users (login, pass_hash, fio, email, phone, birth_date, gender, bio, checkbox) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $login,
                $pass_hash,
                $_POST['fio'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['birth_date'],
                $_POST['gender'],
                $_POST['bio'] ?? '',
                isset($_POST['checkbox']) ? 1 : 0
            ]);
        } catch(PDOException $e) {
            error_log('Insert error: ' . $e->getMessage());
        }
    }
    
    setcookie('save', '1', time() + 24 * 60 * 60);
    header('Location: ./');
}
?>