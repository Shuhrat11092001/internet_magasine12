<?php
header('Content-Type: application/json; charset=utf-8');

require_once '../config/database.php';

try {
    if (isset($_GET['lang'])) {
        $lang = $_GET['lang'];
        $sql = "SELECT * FROM categories WHERE lang = '$lang'";
    }else{
        $sql = "SELECT * FROM categories";
    }
    $categories = [];
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    echo json_encode($categories);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Ошибка сервера: ' . $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        mysqli_close($conn);
    }
}