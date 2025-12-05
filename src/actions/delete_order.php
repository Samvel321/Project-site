<?php
session_start();
header('Content-Type: application/json');

// Проверяем, авторизован ли пользователь. Если нет, возвращаем ошибку.
if (!isset($_SESSION['user']['id'])) {
    echo json_encode(['success' => false, 'message' => 'Пользователь не авторизован.']);
    exit();
}

// Получаем данные заказа из входящего потока и декодируем их.
$orderData = json_decode(file_get_contents('php://input'), true);

// Проверяем, были ли переданы данные заказа и существует ли идентификатор заказа. Если нет, возвращаем ошибку.
if (!$orderData || !isset($orderData['orderId'])) {
    echo json_encode(['success' => false, 'message' => 'Неверные данные заказа.']);
    exit();
}

require_once __DIR__ . '/config.php';

try {
    // Устанавливаем соединение с базой данных.
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USERNAME,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Подготавливаем запрос на удаление заказа из базы данных и выполняем его.
    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = :order_id');
    $stmt->execute(['order_id' => $orderData['orderId']]);

    // Возвращаем успешный результат операции.
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    // В случае ошибки базы данных возвращаем сообщение об ошибке.
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $e->getMessage()]);
}
?>
