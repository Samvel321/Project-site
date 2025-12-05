<?php
// Начинаем сессию для доступа к данным сессии
session_start();

// Устанавливаем заголовок ответа как JSON
header('Content-Type: application/json');

// Проверяем, авторизован ли пользователь (есть ли в сессии его ID)
if (!isset($_SESSION['user']['id'])) {
    // Если пользователь не авторизован, возвращаем ошибку
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit(); // Завершаем выполнение скрипта
}

// Получаем данные заказа из входного потока JSON
$orderData = json_decode(file_get_contents('php://input'), true);

// Проверяем, были ли получены корректные данные заказа
if (!$orderData) {
    // Если данные некорректны, возвращаем ошибку
    echo json_encode(['success' => false, 'message' => 'Invalid order data.']);
    exit(); // Завершаем выполнение скрипта
}

// Подключаем файл конфигурации для доступа к параметрам базы данных
require_once __DIR__ . '/config.php';

try {
    // Создаем новый объект PDO для подключения к базе данных
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USERNAME,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION] // Устанавливаем режим обработки ошибок
    );

    // Подготавливаем SQL-запрос для вставки данных заказа в таблицу orders
    $stmt = $pdo->prepare('INSERT INTO orders (user_id, fio, phone, email, comment, total, items) VALUES (:user_id, :fio, :phone, :email, :comment, :total, :items)');
    
    // Выполняем запрос с параметрами, полученными из данных заказа и сессии
    $stmt->execute([
        ':user_id' => $_SESSION['user']['id'], // ID пользователя из сессии
        ':fio' => $orderData['fio'], // ФИО из данных заказа
        ':phone' => $orderData['phone'], // Телефон из данных заказа
        ':email' => $orderData['email'], // Email из данных заказа
        ':comment' => $orderData['comment'], // Комментарий из данных заказа
        ':total' => $orderData['total'], // Сумма заказа из данных заказа
        ':items' => json_encode($orderData['items']) // Список товаров в заказе, закодированный в JSON
    ]);

    // Получаем ID последней вставленной записи (заказа)
    $orderId = $pdo->lastInsertId();

    // Возвращаем успешный ответ с номером заказа
    echo json_encode(['success' => true, 'orderNumber' => $orderId]);
} catch (PDOException $e) {
    // В случае ошибки базы данных, возвращаем ошибку
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>