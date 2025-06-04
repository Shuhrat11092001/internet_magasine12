<?php
ob_start(); // Буферизация вывода
header('Content-Type: application/json');
require_once '../config/database.php';

// Создаем директорию для загрузки изображений, если она не существует
$upload_dir = '../images/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

try {
    // Проверяем, что получили все необходимые данные
    if (!isset($_POST['name']) || !isset($_POST['category_id']) || !isset($_POST['price'])) {
        throw new Exception('Не все обязательные поля заполнены');
    }

    // Проверяем загрузку файла
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Ошибка при загрузке изображения');
    }

    // Получаем данные из формы
    $name = $_POST['name'];
    $category_id = intval($_POST['category_id']);
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $price = floatval($_POST['price']);
    $original_price = isset($_POST['original_price']) ? floatval($_POST['original_price']) : null;
    $discount = isset($_POST['discount']) ? intval($_POST['discount']) : 0;

    // Обрабатываем загруженное изображение
    $file = $_FILES['image'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

    // Проверяем расширение файла
    if (!in_array($file_extension, $allowed_extensions)) {
        throw new Exception('Недопустимый формат файла. Разрешены только: ' . implode(', ', $allowed_extensions));
    }

    // Генерируем уникальное имя файла
    $new_filename = uniqid() . '.' . $file_extension;
    $upload_path = $upload_dir . $new_filename;

    // Перемещаем загруженный файл
    if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
        throw new Exception('Ошибка при сохранении файла');
    }

    // Путь к изображению для сохранения в базе данных
    $image_path = 'images/products/' . $new_filename;

    // Начинаем транзакцию
    mysqli_begin_transaction($conn);

    // Подготавливаем и выполняем запрос на добавление товара
    $query = "INSERT INTO products (name, description, price, original_price, discount, image, category_id, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssddisi", 
        $name, 
        $description, 
        $price, 
        $original_price,
        $discount,
        $image_path,
        $category_id
    );
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Ошибка при добавлении товара в базу данных');
    }
    // Получаем ID нового товара
    $product_id = mysqli_insert_id($conn);

    // Добавляем запись в таблицу изображений
    $query = "INSERT INTO product_images (product_id, image_url) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "is", $product_id, $image_path);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Ошибка при добавлении изображения товара');
    }

    // Если всё успешно, фиксируем транзакцию
    mysqli_commit($conn);
    ob_end_clean(); // Очистка буфера перед выводом JSON
    // Возвращаем успешный ответ
    echo json_encode([
        'success' => true,
        'message' => 'Товар успешно добавлен',
        'product_id' => mysqli_insert_id($conn)
    ]);

} catch (Exception $e) {
    // В случае ошибки откатываем транзакцию
    mysqli_rollback($conn);

    // Если файл был загружен, удаляем его
    if (isset($upload_path) && file_exists($upload_path)) {
        unlink($upload_path);
    }
    
    // Возвращаем ошибку
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
