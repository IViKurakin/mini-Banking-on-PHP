-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    card_number VARCHAR(16) UNIQUE NOT NULL,
    pin_code VARCHAR(4) NOT NULL,
    balance DECIMAL(10,2) DEFAULT 0.00,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица транзакций
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    type ENUM('deposit', 'withdrawal', 'transfer'),
    amount DECIMAL(10,2),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Добавление тестовых данных
INSERT INTO users (card_number, pin_code, balance, full_name) VALUES
('1234567812345678', '1234', 5000.00, 'Иван Иванов'),
('8765432187654321', '4321', 3000.00, 'Петр Петров');