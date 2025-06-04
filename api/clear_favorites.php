<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

// Начинаем сессию для хранения ID сессии
session_start();

try {
    // Получаем ID сессии
    $session_id = session_id();
    
    // Удаляем все избранные товары пользователя
    $delete_query = "DELETE FROM favorites WHERE session_id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, "s", $session_id);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Ошибка при очистке избранного: ' . mysqli_error($conn));
    }
    
    $affected_rows = mysqli_stmt_affected_rows($stmt);
    
    // Формируем ответ
    echo json_encode([
        'success' => true,
        'deleted_count' => $affected_rows,
        'message' => 'Избранное успешно очищено'
    ]);
    
} catch (Exception $e) {
    // В случае ошибки возвращаем сообщение об ошибке
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
