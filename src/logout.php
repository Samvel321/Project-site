<?php
// Старт сессии
session_start();

// Уничтожаем все данные сессии
$_SESSION = array();
session_destroy();

// Перенаправляем пользователя на страницу входа
header("location: ../Main_page.php");
exit;
?>
