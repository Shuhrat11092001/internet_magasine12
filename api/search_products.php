<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    // Получаем параметры поиска
    $search_query = isset($_GET['query']) ? trim($_GET['query']) : '';
    $category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
    
    // Проверяем, что запрос не пустой
    if (empty($search_query)) {
        throw new Exception('Поисковый запрос не может быть пустым');
    }
    
    // Формируем SQL-запрос для поиска товаров
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE (p.name LIKE ? OR p.description LIKE ?)";
    
    // Если указана категория, добавляем условие
    if ($category_id > 0) {
        $sql .= " AND p.category_id = ?";
    }
    
    // Добавляем сортировку
    $sql .= " ORDER BY p.name ASC";
    
    // Подготавливаем запрос
    $stmt = mysqli_prepare($conn, $sql);
    
    // Формируем параметры для поиска
    $search_param = "%" . $search_query . "%";
    
    if ($category_id > 0) {
        mysqli_stmt_bind_param($stmt, "ssi", $search_param, $search_param, $category_id);
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $search_param, $search_param);
    }
    
    // Выполняем запрос
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Ошибка при выполнении запроса: ' . mysqli_error($conn));
    }
    
    $result = mysqli_stmt_get_result($stmt);
    $products = [];
    
    // Формируем массив товаров
    while ($row = mysqli_fetch_assoc($result)) {
        // Преобразуем числовые значения
        $row['price'] = floatval($row['price']);
        $row['original_price'] = $row['original_price'] ? floatval($row['original_price']) : null;
        $row['discount'] = intval($row['discount']);
        $row['id'] = intval($row['id']);
        $row['category_id'] = intval($row['category_id']);
        
        $products[] = $row;
    }
    
    // Формируем ответ
    echo json_encode([
        'success' => true,
        'products' => $products,
        'total' => count($products),
        'query' => $search_query,
        'category_id' => $category_id
    ]);
    
} catch (Exception $e) {
    // В случае ошибки возвращаем сообщение об ошибке
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
