<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

header('Content-Type: application/json');

// Получаем параметры из GET запроса
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$filters = isset($_GET['filters']) ? json_decode($_GET['filters'], true) : [];
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'ru';

// Проверяем наличие обязательного параметра
if (!$category_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Category ID is required']);
    exit;
}

try {
    // Проверяем соединение с базой данных
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // Базовый запрос
    $query = "SELECT p.*, c.name as category_name 
             FROM products p 
             JOIN categories c ON p.category_id = c.id 
             WHERE p.category_id = ? AND c.lang = ?
             ORDER BY p.created_at DESC";
    
    $params = [$category_id, $lang];
    
    // Добавляем фильтры
    if (!empty($filters)) {
        $whereClauses = [];
        
        if (isset($filters['minPrice'])) {
            $whereClauses[] = "p.price >= ?";
            $params[] = (float)$filters['minPrice'];
        }
        
        if (isset($filters['maxPrice'])) {
            $whereClauses[] = "p.price <= ?";
            $params[] = (float)$filters['maxPrice'];
        }
        
        if (!empty($whereClauses)) {
            $query .= " AND " . implode(" AND ", $whereClauses);
        }
    }
    
    // Подготовленный запрос
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    // Передаем параметры через bind_param
    $types = str_repeat('d', count($params)); // 'd' для чисел, 's' для строк
    $stmt->bind_param($types, ...$params);
    
    $result = $stmt->execute();
    if (!$result) {
        throw new Exception('Failed to execute query: ' . $stmt->error);
    }
    
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Форматируем цены
    foreach ($products as &$product) {
        $product['price'] = number_format($product['price'], 0, '', ' ');
        if ($product['discount']) {
            $product['original_price'] = number_format($product['price'] / (1 - $product['discount'] / 100), 0, '', ' ');
        }
    }
    
    echo json_encode($products);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal server error',
        'details' => $e->getMessage(),
        'query' => $query ?? '',
        'params' => $params ?? []
    ]);
}