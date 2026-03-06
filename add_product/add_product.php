<?php
$host = 'localhost';
$db = 'mysite_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$success = false;

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

$name = $amount = $price = $category = "";
$errors = [];
$categories = [];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    $stmt = $pdo->query("SELECT category_code, category_name_ua FROM categories");
    $categories = $stmt->fetchAll();

} catch (\PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? '');
    $amount = trim($_POST["amount"] ?? '');
    $price = trim($_POST["price"] ?? '');
    $category = trim($_POST["category"] ?? '');
    $photo = $_FILES["photo"] ?? null;

    if ($name === '') {
        $errors['name'] = "Введіть назву";
    }

    if ($amount === '' || !is_numeric($amount) || $amount <= 0) {
        $errors['amount'] = "Кількість має бути додатнім числом";
    }

    if ($price === '' || !is_numeric($price) || $price <= 0) {
        $errors['price'] = "Ціна має бути додатнім числом";
    }

    if ($category === '') {
        $errors['category'] = "Оберіть категорію";
    }

    if (!$photo || $photo['error'] !== 0) {
        $errors['photo'] = "Оберіть зображення";
    }

    if (empty($errors)) {
        $uploadDir = '../images/';
        $photoName = time() . '_' . basename($photo['name']);
        $photoPath = $uploadDir . $photoName;

        if (move_uploaded_file($photo['tmp_name'], $photoPath)) {
            $stmt = $pdo->prepare("INSERT INTO products (name, category_code, amount, price, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $name,
                $category,
                (int)$amount,
                (float)$price,
                'images/' . $photoName
            ]);

            echo "<script>alert('Товар додано!'); window.location.href='../index.php';</script>";
            exit;
        } else {
            $errors['photo'] = "Не вдалося завантажити зображення";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати товар</title>
    <link rel="stylesheet" href="add_product.css">
</head>
<body>
<div class="add-container">
    <h1 class="title">НОВИЙ ТОВАР</h1>

    <form method="POST" enctype="multipart/form-data">
        <div>
            <label for="name">Назва товару</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Введіть назву товару">
            <?php if (isset($errors['name'])): ?>
                <div class="error-text"><?= $errors['name'] ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="category">Категорія товару</label>
            <select id="category" name="category">
                <option value="">-- Оберіть категорію --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['category_code']) ?>" <?= $category === $cat['category_code'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name_ua']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?>
                <div class="error-text"><?= $errors['category'] ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="amount">Кількість товару</label>
            <input type="number" id="amount" name="amount" value="<?= htmlspecialchars($amount) ?>" placeholder="Введіть кількість товару">
            <?php if (isset($errors['amount'])): ?>
                <div class="error-text"><?= $errors['amount'] ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="price">Ціна товару</label>
            <input type="number" id="price" name="price" value="<?= htmlspecialchars($price) ?>" placeholder="Введіть ціну товару">
            <?php if (isset($errors['price'])): ?>
                <div class="error-text"><?= $errors['price'] ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="photo">Фото товару</label>
            <input type="file" id="photo" name="photo" accept="image/*">
            <?php if (isset($errors['photo'])): ?>
                <div class="error-text"><?= $errors['photo'] ?></div>
            <?php endif; ?>
        </div>

        <div class="button">
            <button type="submit" class="btn">Додати</button>
        </div>
    </form>
</div>
</body>
</html>