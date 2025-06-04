<?php
header('Content-Type: application/json');
require_once '../config/database.php';

// Включаем отображение ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Функция для логирования
function logError($message) {
    $logFile = __DIR__ . '/delete_category_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

logError("Начало обработки запроса. Метод: " . $_SERVER['REQUEST_METHOD']);

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    $error = 'Метод не поддерживается';
    logError($error);
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => $error]);
    exit;
}

// Проверяем соединение с базой данных
if (!isset($conn) || $conn->connect_error) {
    $error = 'Ошибка подключения к базе данных: ' . ($conn->connect_error ?? 'Неизвестная ошибка');
    logError($error);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $error]);
    exit;
}

// Получаем ID категории из URL
$categoryId = isset($_GET['id']) ? intval($_GET['id']) : 0;
logError("Получен ID категории: $categoryId");

if ($categoryId <= 0) {
    $error = 'Неверный ID категории';
    logError($error);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $error]);
    exit;
}

try {
    // Начинаем транзакцию
    $conn->begin_transaction();
    
    // 1. Проверяем существование категории и получаем изображение
    $checkSql = "SELECT id, image FROM categories WHERE id = ?";
    logError("Выполнение запроса: $checkSql с ID: $categoryId");
    
    $checkStmt = $conn->prepare($checkSql);
    if ($checkStmt === false) {
        throw new Exception('Ошибка подготовки запроса: ' . $conn->error);
    }
    
    $checkStmt->bind_param("i", $categoryId);
    if (!$checkStmt->execute()) {
        throw new Exception('Ошибка выполнения запроса проверки: ' . $checkStmt->error);
    }
    
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows === 0) {
        $error = 'Категория не найдена';
        logError($error);
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => $error]);
        exit;
    }
    
    $category = $checkResult->fetch_assoc();
    $imagePath = $category['image'] ?? '';
    
    // 2. Проверяем, есть ли товары в этой категории
    $checkProductsSql = "SELECT p.id, pp.photo_url 
                        FROM products p
                        LEFT JOIN product_photos pp ON p.id = pp.product_id
                        WHERE p.category_id = ?";
    $checkProductsStmt = $conn->prepare($checkProductsSql);
    if ($checkProductsStmt === false) {
        throw new Exception('Ошибка подготовки запроса проверки товаров: ' . $conn->error);
    }
    
    $checkProductsStmt->bind_param("i", $categoryId);
    if (!$checkProductsStmt->execute()) {
        throw new Exception('Ошибка выполнения запроса проверки товаров: ' . $checkProductsStmt->error);
    }
    
    $productsResult = $checkProductsStmt->get_result();
    $productImagePaths = [];
    
    while ($product = $productsResult->fetch_assoc()) {
        if (!empty($product['photo_url'])) {
            $productImagePaths[] = '../' . $product['photo_url'];
        }
    }
    
    $checkProductsStmt->close();
    
    // 3. Обновляем или удаляем товары из категории
    $updateProductsSql = "UPDATE products SET category_id = NULL WHERE category_id = ?";
    $updateStmt = $conn->prepare($updateProductsSql);
    if ($updateStmt === false) {
        throw new Exception('Ошибка подготовки запроса обновления товаров: ' . $conn->error);
    }
    
    $updateStmt->bind_param("i", $categoryId);
    if (!$updateStmt->execute()) {
        throw new Exception('Ошибка обновления товаров: ' . $updateStmt->error);
    }
    $updateStmt->close();
    
    // 4. Удаляем категорию
    $deleteSql = "DELETE FROM categories WHERE id = ?";
    logError("Выполнение запроса: $deleteSql с ID: $categoryId");
    
    $deleteStmt = $conn->prepare($deleteSql);
    if ($deleteStmt === false) {
        throw new Exception('Ошибка подготовки запроса на удаление: ' . $conn->error);
    }
    
    $deleteStmt->bind_param("i", $categoryId);
    
    if (!$deleteStmt->execute()) {
        throw new Exception('Ошибка выполнения запроса удаления: ' . $deleteStmt->error);
    }
    
    $affectedRows = $deleteStmt->affected_rows;
    logError("Удалено строк: $affectedRows");
    
    if ($affectedRows === 0) {
        throw new Exception('Не удалось удалить категорию (ни одна строка не была изменена)');
    }
    
    // 5. Если всё успешно, удаляем файлы изображений
    if (!empty($imagePath)) {
        $fullImagePath = '../' . $imagePath;
        if (file_exists($fullImagePath)) {
            unlink($fullImagePath);
        }
    }
    
    // Удаляем изображения товаров, если нужно
    foreach ($productImagePaths as $imagePath) {
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
    
    // Подтверждаем транзакцию
    $conn->commit();
    
    $success = 'Категория и связанные данные успешно удалены';
    logError($success);
    echo json_encode(['success' => true, 'message' => $success]);
    
} catch (Exception $e) {
    // Откатываем изменения в случае ошибки
    if (isset($conn)) {
        $conn->rollback();
    }
    
    $error = 'Ошибка: ' . $e->getMessage();
    logError($error);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $error]);
} finally {
    // Закрываем соединения
    if (isset($checkStmt)) $checkStmt->close();
    if (isset($deleteStmt)) $deleteStmt->close();
    if (isset($conn)) $conn->close();
}

logError("Обработка запроса завершена\n");
?>