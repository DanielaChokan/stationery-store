<?php

header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'mysite_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Не вдалося підключитися до бази даних']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID не передано']);
    exit;
}

$id = (int)$data['id'];

$sql = "DELETE FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Помилка підготовки запиту']);
    exit;
}

$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Товар видалено']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Товар не знайдено']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Помилка при видаленні']);
}

$stmt->close();
$conn->close();