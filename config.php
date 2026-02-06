<?php
// Настройки базы данных для вашего сервера
define('DB_HOST', '134.90.167.42:10306');  // Сервер с портом
define('DB_USER', 'Pokhlebaev');           // Ваш логин
define('DB_PASS', 'XS[JUXFHG2LXSPAF');     // Ваш пароль
define('DB_NAME', 'project_Pokhlebaev');   // Имя базы данных

// Подключение к базе данных
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

// Устанавливаем кодировку UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Проверяем таблицу, если её нет - создаём
$check_table = "CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (!mysqli_query($conn, $check_table)) {
    die("Ошибка создания таблицы: " . mysqli_error($conn));
}

// Проверяем, есть ли тестовые данные
$check_data = "SELECT COUNT(*) as count FROM items";
$result = mysqli_query($conn, $check_data);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    // Добавляем тестовые данные
    $insert_test = "INSERT INTO items (title, content) VALUES 
                    ('Первая запись', 'Добро пожаловать в систему редактирования!'),
                    ('Пример заголовка', 'Это тестовое содержимое для демонстрации работы системы')";
    mysqli_query($conn, $insert_test);
}

mysqli_free_result($result);
?>