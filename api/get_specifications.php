<?php
header('Content-Type: application/json');

function send_json_error($message, $code = 400) {
    http_response_code($code);
    echo json_encode(['error' => $message]);
    exit;
}

require_once '../config/database.php';
if (!$conn) {
    send_json_error("Ошибка подключения к базе данных: " . mysqli_connect_error(), 500);
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? null;

if (!$product_id) {
    send_json_error("product_id не передан", 400);
}

$query = "SELECT * FROM products WHERE id = " . intval($product_id);
$result = mysqli_query($conn, $query);
if (!$result) {
    send_json_error("Ошибка в запросе: " . mysqli_error($conn), 500);
}
$row = mysqli_fetch_assoc($result);
$specification = $row['product_photos_characteristics'] ?? '';
if (!$specification) {
    send_json_error("Характеристики не найдены", 404);
}


echo json_encode(['specification' => $specification]);