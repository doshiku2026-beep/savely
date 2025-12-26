<?php
session_start();
include 'template/db.php';
include 'template/head.php';
include 'template/nav.php';

// Инициализация переменных
$error = '';
$success = '';
$fio = '';
$username = '';
$email = '';

// Обработка формы регистрации
if (isset($_POST['fio'], $_POST['username'], $_POST['email'], $_POST['passwords'])) {
    // Получаем данные из формы
    $fio = trim($_POST['fio']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $passwords = trim($_POST['passwords']);
    
    // Проверка на пустые поля
    if (empty($fio) || empty($username) || empty($email) || empty($passwords)) {
        $error = 'Все поля обязательны для заполнения!';
    } 
    // Проверка email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email!';
    }
    // Проверка длины логина
    elseif (strlen($username) < 3) {
        $error = 'Логин должен содержать минимум 3 символа!';
    }
    // Проверка длины пароля
    elseif (strlen($passwords) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов!';
    }
    else {
        try {
            // Проверка на существующего пользователя
            $check_sql = "SELECT id_us FROM users WHERE login = ? OR email = ?";
            $check_stmt = $pdo->prepare($check_sql);
            $check_stmt->execute([$username, $email]);
            
            if ($check_stmt->rowCount() > 0) {
                $error = 'Пользователь с таким логином или email уже существует!';
            } else {
                // Хеширование пароля
                $hashed_password = password_hash($passwords, PASSWORD_DEFAULT);
                
                // Вставка данных в базу
                $sql = "INSERT INTO users (fio, email, passwords, login, role) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                
                // По умолчанию назначаем роль "user"
                $default_role = "user";
                
                if ($stmt->execute([$fio, $email, $hashed_password, $username, $default_role])) {
                    $success = 'Регистрация успешно завершена!';
                    
                    // Автоматический вход после регистрации (опционально)
                    $_SESSION['user_id'] = $pdo->lastInsertId();
                    $_SESSION['username'] = $username;
                    $_SESSION['role'] = $default_role;
                    
                    // Перенаправление через 2 секунды
                    header("Refresh: 2; url=index.php");
                } else {
                    $error = 'Ошибка при регистрации. Попробуйте снова.';
                }
            }
        } catch (PDOException $e) {
            $error = 'Ошибка базы данных: ' . $e->getMessage();
        }
    }
}

// Обработка ошибки типа поля email в базе данных
try {
    // Проверка структуры таблицы
    $check_email_sql = "SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS 
                        WHERE TABLE_SCHEMA = DATABASE() 
                        AND TABLE_NAME = 'users' 
                        AND COLUMN_NAME = 'email'";
    $email_type = $pdo->query($check_email_sql)->fetchColumn();
    
    if (strpos($email_type, 'int') !== false) {
        $error = 'ВНИМАНИЕ: В базе данных поле email имеет тип INT. Пожалуйста, измените его на VARCHAR в базе данных!';
    }
} catch (Exception $e) {
    // Игнорируем ошибки при проверке структуры
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .register-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <h2 class="form-title">Регистрация</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?><br>
                    <small>Перенаправление на главную...</small>
                </div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">ФИО *</label>
                    <input type="text" name="fio" class="form-control" required 
                           value="<?php echo htmlspecialchars($fio); ?>"
                           placeholder="Иванов Иван Иванович">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Логин *</label>
                    <input type="text" name="username" class="form-control" required 
                           value="<?php echo htmlspecialchars($username); ?>"
                           placeholder="Придумайте логин">
                    <small class="text-muted">Минимум 3 символа</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required 
                           value="<?php echo htmlspecialchars($email); ?>"
                           placeholder="example@mail.ru">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Пароль *</label>
                    <input type="password" name="passwords" class="form-control" required 
                           placeholder="Введите пароль">
                    <small class="text-muted">Минимум 6 символов</small>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Зарегистрироваться</button>
                </div>
            </form>
            
            <div class="text-center mt-3">
                <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>