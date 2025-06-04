<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

require_once '../config/database.php';
mysqli_set_charset($conn, "utf8mb4");

// Получаем session_id из тела POST-запроса
$data = json_decode(file_get_contents('php://input'), true);
$session_id = isset($data['session_id']) ? $data['session_id'] : null;

if ($session_id) {
    $query = "INSERT INTO session (session_id, visit_count, last_visit, created_at) 
              VALUES (?, 1, NOW(), NOW()) 
              ON DUPLICATE KEY UPDATE visit_count = visit_count + 1, last_visit = NOW()";
    
    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'error' => 'Failed to prepare statement']);
        exit;
    }

    if (!mysqli_stmt_bind_param($stmt, "s", $session_id)) {
        echo json_encode(['success' => false, 'error' => 'Failed to bind parameters']);
        exit;
    }


    if (!mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => false, 'error' => 'Failed to execute statement']);
        exit;
    }


    mysqli_stmt_close($stmt);
    
    
}



echo json_encode(['success' => true]);
?>