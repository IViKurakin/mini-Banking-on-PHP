<?php
// dashboard.php - Личный кабинет пользователя
session_start();
include 'config.php';

// Проверка авторизации пользователя
// Если пользователь не авторизован - отправляем на страницу входа
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Проверка времени жизни сессии (30 минут = 1800 секунд)
$current_time = time();
$login_time = $_SESSION['login_time'];
$session_duration = $current_time - $login_time;

if ($session_duration > 1800) {
    // Сессия истекла - уничтожаем и перенаправляем на вход
    session_destroy();
    header("Location: index.php?session_expired=1");
    exit();
}

// Обновляем время последней активности пользователя
$_SESSION['login_time'] = $current_time;

// Получаем данные текущего пользователя из базы данных
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($connection, $query);
$user = mysqli_fetch_assoc($result);

// Переменные для сообщений пользователю
$message = '';
$error = '';

// Обработка операций, если форма была отправлена
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // ОПЕРАЦИЯ ПОПОЛНЕНИЯ СЧЕТА
    if (isset($_POST['deposit'])) {
        $amount = floatval($_POST['amount']); // Преобразуем в число
        
        // Проверяем, что сумма положительная
        if ($amount > 0) {
            // Рассчитываем новый баланс
            $new_balance = $user['balance'] + $amount;
            
            // Обновляем баланс в базе данных
            $update_query = "UPDATE users SET balance = '$new_balance' WHERE id = '$user_id'";
            
            if (mysqli_query($connection, $update_query)) {
                // Записываем транзакцию в историю операций
                $description = "Пополнение счета через личный кабинет";
                $transaction_query = "INSERT INTO transactions (user_id, type, amount, description) 
                               VALUES ('$user_id', 'deposit', '$amount', '$description')";
                mysqli_query($connection, $transaction_query);
                
                // Сообщение об успехе и обновляем данные пользователя
                $message = "Счет успешно пополнен на $" . number_format($amount, 2);
                $user['balance'] = $new_balance;
            } else {
                $error = "Ошибка при пополнении счета. Попробуйте позже.";
            }
        } else {
            $error = "Сумма пополнения должна быть положительной!";
        }
    }
    
    // ОПЕРАЦИЯ СНЯТИЯ СРЕДСТВ
    if (isset($_POST['withdraw'])) {
        $amount = floatval($_POST['amount']);
        
        // Проверяем, что сумма положительная и не превышает баланс
        if ($amount > 0 && $amount <= $user['balance']) {
            // Рассчитываем новый баланс после снятия
            $new_balance = $user['balance'] - $amount;
            
            // Обновляем баланс в базе данных
            $update_query = "UPDATE users SET balance = '$new_balance' WHERE id = '$user_id'";
            
            if (mysqli_query($connection, $update_query)) {
                // Записываем транзакцию в историю операций
                $description = "Снятие наличных через личный кабинет";
                $transaction_query = "INSERT INTO transactions (user_id, type, amount, description) 
                               VALUES ('$user_id', 'withdrawal', '$amount', '$description')";
                mysqli_query($connection, $transaction_query);
                
                // Сообщение об успехе и обновляем данные пользователя
                $message = "Успешно снято $" . number_format($amount, 2);
                $user['balance'] = $new_balance;
            } else {
                $error = "Ошибка при снятии средств. Попробуйте позже.";
            }
        } else {
            $error = "Недостаточно средств на счете или неверная сумма!";
        }
    }
}

// Получаем последние 5 транзакций пользователя для отображения в истории
$transaction_query = "SELECT * FROM transactions WHERE user_id = '$user_id' 
                ORDER BY created_at DESC LIMIT 5";
$transactions_result = mysqli_query($connection, $transaction_query);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - Мини-Банкинг</title>
    <link rel="stylesheet" href="style-dashboard.css">
</head>
<body>
    <!-- Шапка личного кабинета -->
    <div class="header">
        <h1>Личный кабинет банковской карты</h1>
        <div>
            <span>Добро пожаловать, <?php echo $_SESSION['full_name']; ?>!</span>
            <a href="logout.php" class="btn btn-logout" style="margin-left: 20px;">Выйти из системы</a>
        </div>
    </div>
    
    <div class="container">
        <?php 
        // Показываем сообщение об успешной операции
        if ($message != '') { 
            echo '<div class="message">' . $message . '</div>';
        } 
        
        // Показываем сообщение об ошибке
        if ($error != '') { 
            echo '<div class="error">' . $error . '</div>';
        } 
        ?>
        
        <!-- Блок с информацией о счете -->
        <div class="card">
            <h2>Информация о вашем счете</h2>
            <p><strong>Номер банковской карты:</strong> <?php echo $_SESSION['card_number']; ?></p>
            <p><strong>Владелец карты:</strong> <?php echo $_SESSION['full_name']; ?></p>
            <div class="balance">$<?php echo number_format($user['balance'], 2); ?></div>
        </div>
        
        <!-- Блок с операциями -->
        <div class="operations">
            
            <!-- Форма для пополнения счета -->
            <div class="card">
                <h3>Пополнение счета</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="deposit-amount">Сумма пополнения ($):</label>
                        <input type="number" id="deposit-amount" name="amount" 
                               step="0.01" min="0.01" required
                               placeholder="Введите сумму для пополнения">
                    </div>
                    <button type="submit" name="deposit" class="btn btn-deposit">Пополнить счет</button>
                </form>
            </div>
            
            <!-- Форма для снятия средств -->
            <div class="card">
                <h3>Снятие средств</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="withdraw-amount">Сумма снятия ($):</label>
                        <input type="number" id="withdraw-amount" name="amount" 
                               step="0.01" min="0.01" required
                               placeholder="Введите сумму для снятия">
                    </div>
                    <button type="submit" name="withdraw" class="btn btn-withdraw">Снять средства</button>
                </form>
            </div>
            
        </div>
        
        <!-- Блок с историей операций -->
        <div class="card">
            <h3>История последних операций</h3>
            <?php 
            // Проверяем, есть ли транзакции для показа
            if (mysqli_num_rows($transactions_result) > 0) { 
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>Дата и время операции</th>
                            <th>Тип операции</th>
                            <th>Сумма операции</th>
                            <th>Описание операции</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Выводим каждую транзакцию в таблице
                        while ($transaction = mysqli_fetch_assoc($transactions_result)) { 
                        ?>
                            <tr>
                                <td><?php echo $transaction['created_at']; ?></td>
                                <td>
                                    <?php 
                                    // Определяем тип операции для отображения
                                    if ($transaction['type'] == 'deposit') {
                                        echo 'Пополнение счета';
                                    } else {
                                        echo 'Снятие средств';
                                    }
                                    ?>
                                </td>
                                <td class="transaction-<?php echo $transaction['type']; ?>">
                                    $<?php echo number_format($transaction['amount'], 2); ?>
                                </td>
                                <td><?php echo $transaction['description']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <p class="no-transactions">На вашем счете еще не было операций</p>
            <?php } ?>
        </div>
    </div>
</body>
</html>