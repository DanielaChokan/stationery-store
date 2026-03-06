<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role'])) {
    echo json_encode(['error' => 'auth']);
    exit;
}

if (!isset($_GET['q'])) {
    echo json_encode(['error' => 'no_query']);
    exit;
}

$search = trim($_GET['q']);

$pdo = new PDO('mysql:host=localhost;dbname=mysite_db;charset=utf8', 'root', '');

$sql = "SELECT * FROM products WHERE name LIKE :search";
$stmt = $pdo->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['products' => $results]);