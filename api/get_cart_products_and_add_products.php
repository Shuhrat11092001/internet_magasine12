<?php
require_once '../config/database.php';
header('Content-Type: application/json; charset=utf-8');
$session_id = $_GET['session_id'];
$product_id = $_GET['product_id'];
$lang = $_GET['lang'];
$logging = [];

if ($session_id == null || $product_id == null || $lang == null) {
    echo json_encode(['error' => 'Параметры не переданы']);
    exit;
}

try {
    $sql= "SELECT * FROM session_korzina WHERE session_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['error' => 'Ошибка подготовки запроса: ' . mysqli_error($conn)]);
        exit;
    }
    $stmt->bind_param("ss", $session_id, $product_id);
    if (!$stmt->execute()) {
        echo json_encode(['error' => 'Ошибка выполнения запроса: ' . mysqli_error($conn)]);
        exit;
    }
    $result = $stmt->get_result();
    if (!$result) {
        echo json_encode(['error' => 'Ошибка получения результата: ' . mysqli_error($conn)]);
        exit;
    }

    if ($result->num_rows > 0) {
        $logging[] = 'Таблица session_korzina есть карточка товара ' . $product_id;
        $data = $result->fetch_assoc();
        $products_sql = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $products_sql->bind_param("i", $product_id);
        $products_sql->execute();
        $products = $products_sql->get_result()->fetch_assoc();
        
        $response = [
            'success' => true,
            'data' => $products,
            'logging' => $logging
        ];
        echo json_encode($response);
    } else {
        $logging[] = 'Таблица session_korzina нет этого карточки товара ' . $product_id;
        $logging[] = 'Переходим к добавлению товара ' . $product_id;
        $sql = "INSERT INTO session_korzina (session_id, product_id) VALUES (?, ?)";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['error' => 'Ошибка подготовки запроса: ' . mysqli_error($conn)]);
            exit;
        }
        $stmt->bind_param("ss", $session_id, $product_id);
        $logging[] = 'Добавление в таблицу session_korzina данные товара ' . $product_id;
        if (!$stmt->execute()) {
            echo json_encode(['error' => 'Ошибка выполнения запроса: ' . mysqli_error($conn)]);
            exit;
        }



        $logging[] = 'Получение данных товара ' . $product_id;
        $products_sql = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $products_sql->bind_param("i", $product_id);
        if (!$products_sql->execute()) {
            echo json_encode(['error' => 'Ошибка выполнения запроса: ' . mysqli_error($conn)]);
            exit;
        }
        $products = $products_sql->get_result()->fetch_assoc();
        if (!$products) {
            echo json_encode(['error' => 'Ошибка получения результата: ' . mysqli_error($conn)]);
            exit;
        }
        
        $response = [
            'success' => true,
            'data' => $products,
            'logging' => $logging
        ];
        echo json_encode($response);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Произошла ошибка при обработке запроса ' . $e->getMessage()]);
}
$conn->close();
?>