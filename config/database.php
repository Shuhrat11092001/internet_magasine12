<?php
error_reporting(E_ALL);
ini_set('display_errors', 'all');

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'internet_magazin_mebeli');

// Попытка подключения к MySQL базе данных
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Проверка соединения
if($conn === false){
    die("Ошибка подключения к базе данных: " . mysqli_connect_error());
}

// Установка кодировки
mysqli_set_charset($conn, "utf8mb4");
?>
