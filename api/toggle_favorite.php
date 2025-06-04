<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

// Начинаем сессию для хранения ID сессии
session_start();

try {
    // Получаем ID товара из POST-запроса
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    // Проверяем, что ID товара передан
    if ($product_id <= 0) {
        throw new Exception('Не указан ID товара');
    }
    
    // Проверяем, что товар существует
    $check_product = "SELECT id FROM products WHERE id = ?";
    $stmt = mysqli_prepare($conn, $check_product);
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 0) {
        throw new Exception('Товар не найден');
    }
    
    // Получаем ID пользователя (если пользователь авторизован)
    // В данном примере мы используем только ID сессии, но можно добавить поддержку авторизованных пользователей
    $user_id = null;
    $session_id = session_id();
    
    // Проверяем, есть ли уже этот товар в избранном
    $check_favorite = "SELECT id FROM favorites WHERE session_id = ? AND product_id = ?";
    $stmt = mysqli_prepare($conn, $check_favorite);
    mysqli_stmt_bind_param($stmt, "si", $session_id, $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $is_favorite = mysqli_num_rows($result) > 0;
    $favorite_id = $is_favorite ? mysqli_fetch_assoc($result)['id'] : null;
    
    if ($is_favorite) {
        // Если товар уже в избранном, удаляем его
        $delete_query = "DELETE FROM favorites WHERE id = ?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $favorite_id);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Ошибка при удалении из избранного: ' . mysqli_error($conn));
        }
        
        $action = 'removed';
    } else {
        // Если товара нет в избранном, добавляем его
        $insert_query = "INSERT INTO favorites (user_id, product_id, session_id) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "iis", $user_id, $product_id, $session_id);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Ошибка при добавлении в избранное: ' . mysqli_error($conn));
        }
        
        $action = 'added';
    }
    
    // Получаем общее количество товаров в избранном
    $count_query = "SELECT COUNT(*) as count FROM favorites WHERE session_id = ?";
    $stmt = mysqli_prepare($conn, $count_query);
    mysqli_stmt_bind_param($stmt, "s", $session_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $favorites_count = mysqli_fetch_assoc($result)['count'];
    
    // Формируем ответ
    echo json_encode([
        'success' => true,
        'action' => $action,
        'product_id' => $product_id,
        'favorites_count' => $favorites_count,
        'message' => $action == 'added' ? 'Товар добавлен в избранное' : 'Товар удален из избранного'
    ]);
    
} catch (Exception $e) {
    // В случае ошибки возвращаем сообщение об ошибке
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
