<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'config/database.php'; // Подключаем базу

$sql = "SELECT * FROM categories";
$result = mysqli_query($conn, $sql);

$categories = [];

while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row; // Добавляем в массив
}

echo json_encode($categories); // Возвращаем JSON
?>
