<?php
// 1. Подключаемся к базе данных
require_once '../config/database.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Проверка на POST-запрос
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['status' => 'error', 'message' => 'Доступ запрещен']));
}

header('Content-Type: application/json');

try {
    // 2. Получаем и валидируем данные из формы
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $discount = intval($_POST['discount'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $link_to_youtube = trim($_POST['link_to_youtube'] ?? '');
    $images = $_FILES['images'] ?? [];
    $images_characteristics = $_FILES['images_characteristics'] ?? [];
    $lang = $_POST['lang'] ?? 'ru';

    // Валидация обязательных полей
    if (empty($name) || empty($description) || $price <= 0 || $category_id <= 0) {
        throw new Exception('Пожалуйста, заполните все обязательные поля');
    }

    // Начинаем транзакцию
    $conn->begin_transaction();

    // Инициализация переменной для пути к файлу характеристик
    $db_path = '';
    // Обрабатываем только первое загруженное изображение характеристик
    if ($images_characteristics['error'][0] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($images_characteristics['name'][0], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($ext, $allowed)) {
            $photo_name = 'characteristics_' . uniqid() . '.' . $ext;
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Internet-magazine/uploads/characteristics/';
            $photo_path = $upload_dir . $photo_name;
            
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if (move_uploaded_file($images_characteristics['tmp_name'][0], $photo_path)) {
                // Сохраняем относительный путь для базы данных
                $db_path = 'uploads/characteristics/' . $photo_name;
            }
        }
    }

    // 3. Сохраняем товар в базу данных
    $sql = "INSERT INTO products (name, description, price, discount, category_id, youtube_url, lang, product_photos_characteristics) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception('Ошибка подготовки запроса: ' . $conn->error);
    }

    $stmt->bind_param("ssdiisss", $name, $description, $price, $discount, $category_id, $link_to_youtube, $lang, $db_path);
    
    if (!$stmt->execute()) {
        throw new Exception('Ошибка при сохранении товара: ' . $stmt->error);
    }
    
    $product_id = $conn->insert_id;
    $stmt->close();

    // 4. Обработка основных изображений
    if (!empty($images['tmp_name'][0])) {
        $sql = "INSERT INTO product_images (product_id, image_url) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            throw new Exception('Ошибка подготовки запроса для изображений: ' . $conn->error);
        }

        foreach ($images['tmp_name'] as $key => $tmp_name) {
            if ($images['error'][$key] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($images['name'][$key], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (!in_array($ext, $allowed)) {
                    continue; // Пропускаем файлы с недопустимыми расширениями
                }

                $photo_name = uniqid() . '.' . $ext;
                $photo_path = "uploads/products/" . $photo_name;
                
                if (!file_exists("uploads/products")) {
                    mkdir("uploads/products", 0777, true);
                }
                
                if (move_uploaded_file($tmp_name, $photo_path)) {
                    $stmt->bind_param("is", $product_id, $photo_path);
                    if (!$stmt->execute()) {
                        error_log('Ошибка сохранения изображения: ' . $stmt->error);
                    }
                }
            }
        }
        $stmt->close();
    }

    // Если все успешно, фиксируем изменения
    $conn->commit();
    echo json_encode(['status' => 'success', 'message' => 'Товар успешно сохранен']);

} catch (Exception $e) {
    // В случае ошибки откатываем изменения
    if (isset($conn)) {
        $conn->rollback();
    }
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}