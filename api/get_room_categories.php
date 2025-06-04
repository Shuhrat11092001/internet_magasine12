<?php
include_once '../config/database.php';

$query = "SELECT * FROM categories WHERE type = 'room_category'";
$result = mysqli_query($conn, $query);

$categories = [];
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

if (!empty($categories)) {
    $categories = ['success' => true , 'data' => $categories];
}

header('Content-Type: application/json');
echo json_encode($categories);
