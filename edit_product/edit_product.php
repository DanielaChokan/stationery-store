<?php
$host = 'localhost';
$db = 'mysite_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

$errors = [];
$categories = [];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    $stmt = $pdo->query("SELECT category_code, category_name_ua FROM categories");
    $categories = $stmt->fetchAll();

} catch (\PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Товар не вказаний");
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Товар не знайдено");
}

$name = $product['name'];
$category = $product['category_code'];
$amount = $product['amount'];
$price = $product['price'];
$currentImage = $product['image'];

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

    $newImagePath = $currentImage;
    if ($photo && $photo['error'] === 0) {
        $uploadDir = '../images/';
        $photoName = time() . '_' . basename($photo['name']);
        $photoPath = $uploadDir . $photoName;

        if (!move_uploaded_file($photo['tmp_name'], $photoPath)) {
            $errors['photo'] = "Не вдалося завантажити нове зображення";
        } else {
            
            if (file_exists("../" . $currentImage)) {
                unlink("../" . $currentImage);
            }
            $newImagePath = 'images/' . $photoName;
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, category_code = ?, amount = ?, price = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $category, (int)$amount, (float)$price, $newImagePath, $id]);

        echo "<script>alert('Товар оновлено!'); window.location.href='../index.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагувати товар</title>
    <link rel="stylesheet" href="edit_product.css">
</head>
<body>
<div class="edit-container">
    <h1>Редагувати товар</h1>

    <form method="POST" enctype="multipart/form-data">
        <div>
            <label>Назва товару</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
            <?php if (isset($errors['name'])) echo "<div style='color:red'>{$errors['name']}</div>"; ?>
        </div>

        <div>
            <label>Категорія товару</label>
            <select name="category">
                <option value="">-- Оберіть категорію --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['category_code']) ?>" <?= $category === $cat['category_code'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name_ua']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])) echo "<div style='color:red'>{$errors['category']}</div>"; ?>
        </div>

        <div>
            <label>Кількість товару</label>
            <input type="number" name="amount" value="<?= htmlspecialchars($amount) ?>">
            <?php if (isset($errors['amount'])) echo "<div style='color:red'>{$errors['amount']}</div>"; ?>
        </div>

        <div>
            <label>Ціна товару</label>
            <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($price) ?>">
            <?php if (isset($errors['price'])) echo "<div style='color:red'>{$errors['price']}</div>"; ?>
        </div>

        <div>
            <label>Поточне фото</label><br>
            <img src="../<?= htmlspecialchars($currentImage) ?>" alt="Фото товару" style="max-width:200px"><br>
            <label>Завантажити нове фото (за бажанням)</label>
            <input type="file" name="photo" accept="image/*">
            <?php if (isset($errors['photo'])) echo "<div style='color:red'>{$errors['photo']}</div>"; ?>
        </div>

        <div class="button">
            <button type="submit" class="btn">Оновити товар</button>
        </div>
    </form>
</div>
</body>
</html>