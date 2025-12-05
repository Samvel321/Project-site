<?php
session_start();

require_once __DIR__ .'/../helpers.php';

$email = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;

$pdo = getPDO();


// Проверка учетных данных
$stmt = $pdo->prepare('SELECT id, email, password FROM users WHERE email = :email');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Проверка пароля
if ($user && password_verify($password, $user['password'])) {
    // Если пользователь найден и пароль верен, сохраняем его ID в сессии
    $_SESSION['user']['id'] = $user['id'];
    // Перенаправляем на страницу пользователя
    header('Location: ../../user.php');
    exit();
}

if ($user) {
    // Если пользователь найден, сохраняем его ID в сессии
    $_SESSION['user']['id'] = $user['id'];
    // Перенаправляем на страницу пользователя
    header('Location: ../../user.php');
    exit(); 
}
?>
