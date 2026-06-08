<?php
// ==================== НАСТРОЙКИ ПОДКЛЮЧЕНИЯ К БАЗЕ ДАННЫХ ====================
// Стандартные настройки для OpenServer (измените, если у вас другие)
$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; // По умолчанию в OpenServer пароль пустой
$db_name = 'autoparts';

// ==================== ФУНКЦИЯ ПОДКЛЮЧЕНИЯ К БД ====================
function getDBConnection() {
    global $db_host, $db_user, $db_pass, $db_name;
    
    // Создаем подключение через MySQLi
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    
    // Проверяем успешность подключения
    if ($conn->connect_error) {
        // Выводим ошибку (для учебного проекта это допустимо)
        die("Ошибка подключения к базе данных: " . $conn->connect_error);
    }
    
    // Устанавливаем кодировку utf8mb4 для корректного отображения русского текста
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// ==================== ФУНКЦИЯ ПОЛУЧЕНИЯ ВСЕХ ТОВАРОВ ====================
function getAllProducts() {
    $conn = getDBConnection();
    
    // SQL-запрос для выборки всех товаров
    $sql = "SELECT id, name, article, category, price, image, in_stock FROM products ORDER BY id ASC";
    $result = $conn->query($sql);
    
    $products = [];
    
    // Если товары найдены, собираем их в массив
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    // Закрываем подключение
    $conn->close();
    
    return $products;
}
?>