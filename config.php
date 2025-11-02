<?php
// config.php
$host = 'localhost';
$username = 'root';  
$password = '';
$database = 'bank';

// Создание соединения
$connection = mysqli_connect($host, $username, $password, $database);

// Проверка соединения
if (!$connection) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

// Установка кодировки
mysqli_set_charset($connection, "utf8");
?>