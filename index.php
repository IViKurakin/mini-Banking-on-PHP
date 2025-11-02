<?php
// index.php - Главная страница входа в систему
session_start();
include 'config.php';

// Проверяем, авторизован ли пользователь
// Если да - перенаправляем в личный кабинет
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Переменная для хранения сообщения об ошибке
$error = '';

// Проверяем, была ли отправлена форма входа
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Получаем и очищаем данные из формы
    $card_number = mysqli_real_escape_string($connection, $_POST['card_number']);
    $pin_code = mysqli_real_escape_string($connection, $_POST['pin_code']);
    
    // SQL запрос для поиска пользователя в базе данных
    $query = "SELECT * FROM users WHERE card_number = '$card_number' AND pin_code = '$pin_code'";
    $result = mysqli_query($connection, $query);
    
    // Проверяем, найден ли пользователь
    if (mysqli_num_rows($result) == 1) {
        // Пользователь найден - получаем его данные
        $user = mysqli_fetch_assoc($result);
        
        // Сохраняем данные пользователя в сессию
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['card_number'] = $user['card_number'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['login_time'] = time(); // Запоминаем время входа
        
        // Перенаправляем в личный кабинет
        header("Location: dashboard.php");
        exit();
        
    } else {
        // Пользователь не найден - показываем ошибку
        $error = "Неверный номер карты или PIN-код!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мини-Банкинг - Вход</title>
    <link rel="stylesheet" href="style-login.css">
</head>
<body>
    <div class="container">
        <h1>Мини-Банкинг</h1>
        
        <?php 
        // Показываем сообщение об ошибке, если оно есть
        if ($error != '') { 
            echo '<div class="error">' . $error . '</div>';
        } 
        ?>
        
        <!-- Форма для входа в систему -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="card_number">Номер карты:</label>
                <input type="text" id="card_number" name="card_number" required 
                       pattern="[0-9]{16}" title="16 цифр номера карты"
                       placeholder="Введите 16 цифр номера карты">
            </div>
            
            <div class="form-group">
                <label for="pin_code">PIN-код:</label>
                <input type="password" id="pin_code" name="pin_code" required 
                       pattern="[0-9]{4}" title="4 цифры PIN-кода"
                       placeholder="Введите 4 цифры PIN-кода">
            </div>
            
            <button type="submit" class="btn">Войти в систему</button>
        </form>
        
        <!-- Блок с демонстрационными данными для тестирования -->
        <div class="demo-info">
            <strong>Демо-данные для тестирования:</strong><br>
            Карта: 1234567812345678, PIN: 1234<br>
            Карта: 8765432187654321, PIN: 4321
        </div>
    </div>
</body>
</html>