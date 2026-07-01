<?php
require_once 'db.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if ($action === 'login') {
        $stmt = $pdo->prepare("SELECT * FROM Users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: profile.php");
            exit();
        } else {
            $error = "Неверный e-mail или пароль!";
        }
    } elseif ($action === 'register') {
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $phone = trim($_POST['phone']);
        
        // Проверка существования почты
        $stmt = $pdo->prepare("SELECT * FROM Users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Этот e-mail уже зарегистрирован!";
        } else {
            $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
            $ins = $pdo->prepare("INSERT INTO Users (first_name, last_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'client')");
            $ins->execute([$first_name, $last_name, $email, $phone, $hashed_pass]);
            
            // Автоматический логин после успешной регистрации
            $new_user_id = $pdo->lastInsertId();
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['user_role'] = 'client';
            header("Location: profile.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в клуб — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="auth-container" style="display: flex; flex-direction: column; gap: 2rem;">
        <?php if ($error): ?>
            <p style="color: var(--color-terracotta); text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 900px; width: 100%; margin: 0 auto;">
            <!-- Вход -->
            <div class="auth-card" style="max-width: 100%;">
                <h3>Авторизация</h3>
                <form action="auth.php" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                    <input type="hidden" name="action" value="login">
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" required class="form-control" placeholder="anna@mail.ru">
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" required class="form-control" placeholder="******">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Войти</button>
                </form>
            </div>

            <!-- Регистрация -->
            <div class="auth-card" style="max-width: 100%;">
                <h3>Регистрация</h3>
                <form action="auth.php" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                    <input type="hidden" name="action" value="register">
                    <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label>Имя</label>
                            <input type="text" name="first_name" required class="form-control" placeholder="Иван">
                        </div>
                        <div>
                            <label>Фамилия</label>
                            <input type="text" name="last_name" required class="form-control" placeholder="Иванов">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+7 (___) ___-__-__">
                    </div>
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" required class="form-control" placeholder="ivan@mail.ru">
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" required class="form-control" placeholder="Минимум 6 символов">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Создать аккаунт</button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>