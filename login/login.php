<?php
session_start();

$loginSuccess = false;
$errors = [];

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mysite_db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=UTF8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Введіть коректну пошту";
    }

    if (strlen($password) < 8) {
        $errors['password'] = "Пароль має містити мінімум 8 символів";
    }

    if (empty($errors)) {

        $stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];

            if ($user['role'] === 'admin') {
                echo "<script>alert('Успішний вхід як адмін!'); window.location.href = '../index.php';</script>";
            } else {
                echo "<script>alert('Вас успішно авторизовано!'); window.location.href = '../index.php';</script>";
            }
            exit;
        } else {
            $errors['general'] = "Невірна пошта або пароль";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <div class="login-container">
        <h1 class="title">ВХІД</h1>

        <?php if (isset($errors['general'])): ?>
            <div class="error-text" style="color: red; font-size: 14px;"><?= $errors['general'] ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" id="login-form">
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

            <div class="checkbox-container">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Запам'ятати мене</label>
            </div>

            <div class="button-group">
                <button type="submit" class="btn primary">Увійти</button>
                <a href="../signup/signup.php">
                    <button type="button" class="btn secondary">Реєстрація</button>
                </a>
            </div>

            <div class="forgot-password">
                <a href="#">Забули пароль?</a>
            </div>
        </form>
    </div>
</body>

</html>