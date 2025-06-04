<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

require_once '../config/database.php';

// Устанавливаем кодировку соединения
mysqli_set_charset($conn, "utf8mb4");

// Получаем параметры фильтрации
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$price_filter = isset($_GET['price_filter']) ? $_GET['price_filter'] : '';
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 1000000;
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'created_at';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'DESC';

// Формируем SQL запрос
$query = "SELECT * FROM products WHERE 1=1";

// Добавляем условия фильтрации
if ($category_id > 0) {
    $query .= " AND category_id = " . $category_id;
}

if ($min_price > 0 || $max_price < 1000000) {
    $query .= " AND price BETWEEN " . $min_price . " AND " . $max_price;
}

// Добавляем сортировку
$allowed_sort_fields = ['price', 'name', 'created_at'];
$allowed_sort_orders = ['ASC', 'DESC'];

if (in_array($sort_by, $allowed_sort_fields) && in_array($sort_order, $allowed_sort_orders)) {
    $query .= " ORDER BY " . $sort_by . " " . $sort_order;
} else {
    $query .= " ORDER BY created_at DESC";
}

// Выполняем запрос
$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка запроса: ' . mysqli_error($conn)
    ]);
    exit;
}

// Формируем массив товаров
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

// Возвращаем результат
echo json_encode([
    'success' => true,
    'products' => $products,
    'count' => count($products)
]);

mysqli_close($conn);
?>
