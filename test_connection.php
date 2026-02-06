<?php
echo "<h2>Проверка подключения к базе данных</h2>";

$host = '134.90.167.42:10306';
$user = 'Pokhlebaev';
$pass = 'XS[JUXFHG2LXSPAF';
$db = 'project_Pokhlebaev';

echo "<p>Попытка подключения к: $host</p>";
echo "<p>Пользователь: $user</p>";
echo "<p>База данных: $db</p>";

// Попытка подключения
$conn = mysqli_connect($host, $user, $pass, $db);

if ($conn) {
    echo "<p style='color: green;'>✅ Подключение успешно!</p>";
    
    // Проверяем версию MySQL
    $version = mysqli_get_server_info($conn);
    echo "<p>Версия MySQL: $version</p>";
    
    // Показываем список таблиц
    $tables = mysqli_query($conn, "SHOW TABLES");
    echo "<h3>Таблицы в базе данных:</h3>";
    echo "<ul>";
    while ($table = mysqli_fetch_array($tables)) {
        echo "<li>" . $table[0] . "</li>";
    }
    echo "</ul>";
    
    mysqli_close($conn);
} else {
    echo "<p style='color: red;'>❌ Ошибка подключения: " . mysqli_connect_error() . "</p>";
    
    // Дополнительная информация об ошибке
    echo "<h3>Диагностика:</h3>";
    echo "<p>1. Проверьте, что сервер MySQL запущен на порту 10307</p>";
    echo "<p>2. Проверьте правильность логина и пароля</p>";
    echo "<p>3. Проверьте права доступа пользователя к базе данных</p>";
    echo "<p>4. Убедитесь, что база данных 'project_Pokhlebaev' существует</p>";
}
?>