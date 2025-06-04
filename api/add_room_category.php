<?php
header('Content-Type: application/json');

// Включаем вывод ошибок для отладки
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключаемся к БД
require_once '../config/database.php';

// Проверяем подключение
if (!$conn) {
    die(json_encode(['success' => false, 'error' => 'Ошибка подключения к БД: ' . mysqli_connect_error()]));
}

// Проверяем, что все необходимые поля заполнены
if (empty($_POST['name'])) {
    echo json_encode(['success' => false, 'error' => 'Не заполнено название категории']);
    exit;
}

// Обработка загрузки изображения
$imagePath = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        $imagePath = 'uploads/' . $fileName;
    } else {
        echo json_encode(['success' => false, 'error' => 'Ошибка загрузки изображения']);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Изображение не загружено']);
    exit;
}

// Получаем данные из формы
$name = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
$lang = mysqli_real_escape_string($conn, $_POST['lang'] ?? 'ru'); // По умолчанию русский

try {
    // Вставляем данные в БД
    $query = "INSERT INTO categories (name, description, image, type, lang) 
              VALUES ('$name', '$description', '$imagePath', 'room_category', '$lang')";
    
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception(mysqli_error($conn));
    }
} catch (Exception $e) {
    // Удаляем загруженный файл в случае ошибки
    if (!empty($imagePath) && file_exists('../' . $imagePath)) {
        unlink('../' . $imagePath);
    }
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();