<?php
header('Content-Type: application/json');

// Подключаемся к БД
require_once '../config/database.php';

// Проверяем подключение
if (!$conn) {
    die(json_encode(['success' => false, 'error' => 'Ошибка подключения к БД']));
}

// Проверяем, что передан ID категории
if (empty($_POST['id'])) {
    echo json_encode(['success' => false, 'error' => 'Не указан ID категории']);
    exit;
}

// Экранируем ID для безопасности
$categoryId = mysqli_real_escape_string($conn, $_POST['id']);

try {
    // Начинаем транзакцию
    mysqli_begin_transaction($conn);

    // 1. Получаем информацию о категории, включая путь к изображению
    $query = "SELECT image FROM categories WHERE id = '$categoryId'";
    $result = mysqli_query($conn, $query);
    
    if (!$result || mysqli_num_rows($result) === 0) {
        throw new Exception('Категория не найдена');
    }
    
    $category = mysqli_fetch_assoc($result);
    $imagePath = $category['image'];

    // 2. Удаляем запись из базы данных
    $query = "DELETE FROM categories WHERE id = '$categoryId'";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        throw new Exception('Ошибка при удалении категории из базы данных');
    }

    // 3. Если запись удалена успешно, удаляем файл изображения
    if (!empty($imagePath)) {
        $fullImagePath = '../' . $imagePath; // Добавляем ../ так как файл находится на уровень выше
        if (file_exists($fullImagePath)) {
            unlink($fullImagePath);
        }
    }

    // Если всё прошло успешно, подтверждаем транзакцию
    mysqli_commit($conn);
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    // В случае ошибки откатываем изменения
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();