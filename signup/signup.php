<?php
session_start();

$errors = [];
$success = false;

$host = 'localhost';
$db   = 'mysite_db'; 
$user = 'root';      
$pass = '';   
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Помилка підключення до БД: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $surname = trim($_POST["surname"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $passwordCheck = trim($_POST["passwordCheck"]);

    if (empty($name)) {
        $errors['name'] = "Введіть ім'я";
    }

    if (empty($surname)) {
        $errors['surname'] = "Введіть прізвище";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Введіть коректну пошту";
    }

    if (strlen($password) < 8) {
        $errors['password'] = "Пароль має містити мінімум 8 символів";
    }

    if (empty($passwordCheck)) {
        $errors['passwordCheck'] = "Підтвердіть пароль";
    } elseif ($password !== $passwordCheck) {
        $errors['passwordCheck'] = "Повинен збігатися з основним паролем";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = "Користувач з такою поштою вже існує";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $fullName = $name . ' ' . $surname;

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([$fullName, $email, $hashedPassword]);

            echo "<script>alert('Успішна реєстрація!'); window.location.href='../index.php';</script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="login-container">
        <h1 class="title">РЕЄСТРАЦІЯ</h1>

        <form method="POST" action="signup.php" id="login-form">
            <div>
                <label for="name">Ваше ім'я</label>
                <input type="text" id="name" name="name" placeholder="Введіть Ваше ім'я" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                <?php if (isset($errors['name'])): ?>
                    <div class="error-text" style="color: red; font-size: 14px;"><?= $errors['name'] ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="surname">Ваше прізвище</label>
                <input type="text" id="surname" name="surname" placeholder="Введіть Ваше прізвище" value="<?= htmlspecialchars($_POST['surname'] ?? '') ?>">
                <?php if (isset($errors['surname'])): ?>
                    <div class="error-text" style="color: red; font-size: 14px;"><?= $errors['surname'] ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="email">E-Mail адреса</label>
                <input type="email" id="email" name="email" placeholder="Введіть Ваш E-Mail" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="error-text" style="color: red; font-size: 14px;"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" placeholder="Введіть Ваш пароль">
                <?php if (isset($errors['password'])): ?>
                    <div class="error-text" style="color: red; font-size: 14px;"><?= $errors['password'] ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="passwordCheck">Підтвердіть пароль</label>
                <input type="password" id="passwordCheck" name="passwordCheck" placeholder="Введіть Ваш пароль ще раз">
                <?php if (isset($errors['passwordCheck'])): ?>
                    <div class="error-text" style="color: red; font-size: 14px;"><?= $errors['passwordCheck'] ?></div>
                <?php endif; ?>
            </div>

            <div class="button">
                <button type="submit" class="btn">Зареєструватися</button>
            </div>
        </form>
    </div>
</body>
</html>