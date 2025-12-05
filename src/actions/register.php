<?php

// Подключаем файл с вспомогательными функциями
require_once __DIR__ .'/../helpers.php';

// Получаем данные из POST-запроса
$name = $_POST['name']; 
$email = $_POST['email']; 
$password = $_POST['password']; 


// Инициализируем массив для хранения сообщений о валидации
$_SESSION['validation'] = [];

// Проверяем, заполнено ли поле имени
if (empty($name)) {
    // Если поле имени пустое, добавляем сообщение о неверном имени
    $_SESSION['validation']['name'] = 'Неверное имя';
}

// Получаем объект PDO для взаимодействия с базой данных
$pdo = getPDO();

// SQL-запрос для вставки нового пользователя в таблицу users
$query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";

// Подготавливаем параметры для выполнения запроса
$params = [
    'name' => $name, // Имя пользователя
    'email' => $email, // Email пользователя
    'password' => password_hash($password, PASSWORD_DEFAULT) // Хэшированный пароль пользователя
];

// Подготавливаем SQL-запрос к выполнению
$stmt = $pdo->prepare($query);

// Выполняем запрос с указанными параметрами
$stmt->execute($params);

// Перенаправляем пользователя на главную страницу после успешной регистрации
header('Location: ../../Main_page.php');
exit(); // Обязательно завершаем выполнение скрипта после перенаправления
?>
