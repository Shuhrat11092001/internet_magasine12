<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    // Проверяем обязательные поля
    if (empty($_POST['name']) || empty($_FILES['image']['tmp_name']) || empty($_POST['lang'])) {
        throw new Exception('Не заполнены все обязательные поля');
    }

    // Проверяем и создаем директорию для загрузки
    $uploadDir = '../uploads/categories/';
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            throw new Exception('Не удалось создать директорию для загрузки');
        }
    }

    // Валидация изображения
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = mime_content_type($_FILES['image']['tmp_name']);
    
    if (!in_array($fileType, $allowedTypes)) {
        throw new Exception('Недопустимый формат изображения. Разрешены только JPG, PNG и GIF');
    }

    // Генерируем уникальное имя файла
    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid() . '.' . $extension;
    $imagePath = $uploadDir . $fileName;

    // Загружаем файл
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        throw new Exception('Ошибка при загрузке изображения');
    }

    // Подготавливаем данные
    $name = htmlspecialchars(trim($_POST['name']));
    $description = !empty($_POST['description']) ? htmlspecialchars(trim($_POST['description'])) : '';
    $lang = htmlspecialchars(trim($_POST['lang']));
    $relativeImagePath = 'uploads/categories/' . $fileName;

    // Вставляем данные в БД
    $stmt = mysqli_prepare($conn, "INSERT INTO categories (name, description, image, lang) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception('Ошибка подготовки запроса: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ssss", $name, $description, $relativeImagePath, $lang);
    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
        throw new Exception('Ошибка при добавлении категории: ' . mysqli_error($conn));
    }

    echo json_encode([
        'success' => true,
        'message' => 'Категория успешно добавлена!',
        'category_id' => mysqli_insert_id($conn)
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>