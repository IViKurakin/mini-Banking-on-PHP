<?php
// logout.php - Выход из системы
session_start();

// Очищаем все данные сессии
$_SESSION = array();

// Уничтожаем сессию на сервере
session_destroy();

// Перенаправляем пользователя на главную страницу
header("Location: index.php");
exit();
?>