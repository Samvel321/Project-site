<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="CSS/product.css">
    <link rel="stylesheet" href="CSS/header.css">
    <link rel="stylesheet" href="CSS/footer.css">
    <link rel="stylesheet" href="CSS/user_basket.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
</head>
<body>
<header>
    <a href="Main_page.php"><img class="logo" src="Photo/logo.png"></a>
    <button class="catalog-button" onclick="openCatalog()"><span>Каталог</span></button>
    <div id="catalogModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCatalog()">&times;</span>
            <h2>Каталог товаров</h2>
            <a href="power_tools.php">Электроинструменты</a><br>
            <a href="petrol_tools.php">Бензоинструменты</a><br>
            <a href="Joinery.php">Скобяные изделия</a><br>
            <a href="ironmongery.php">Столярные изделия</a><br>
            <a href="Building_materials.php">Стройматериалы</a><br>
            <a href="Paints.php">Краски</a><br>
            <a href="Floor_coverings.php">Напольные покрытия</a>
        </div>
    </div>
    <a href="basket.html"><img class="basket" src="Photo/basket.png"></a>
    <p class="basket_kol" id="cartCount">Корзина: <br>0 товаров</p>
</header>
<div class="product-container">
    <div class="user">
        <?php
        session_start();

        if (!isset($_SESSION['user']['id'])) {
            header('Location: Main_page.php');
            exit();
        }

        $userId = $_SESSION['user']['id'];
        require_once 'src\actions\login.php';

        try {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
            $stmt->execute(['id' => $userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                echo "<h1>Информация о пользователе:</h1>";
                echo "<p>ID: " . $user['id'] . "</p>";
                echo "<p>Имя: " . $user['name'] . "</p>";
                echo "<p>Email: " . $user['email'] . "</p>";

                // Получаем заказы пользователя
                $stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = :user_id');
                $stmt->execute(['user_id' => $userId]);
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($orders) {
                    echo "<h2>Ваши заказы:</h2>";
                    foreach ($orders as $order) {
                        echo "<div class='order'>";
                        echo "<p>Номер заказа: " . $order['id'] . "</p>";
                        echo "<p>ФИО: " . $order['fio'] . "</p>";
                        echo "<p>Телефон: " . $order['phone'] . "</p>";
                        echo "<p>Комментарий: " . $order['comment'] . "</p>";
                        echo "<p>Пункт выдачи: Ул. Примерная д. 123 ";
                        echo "<p>Сумма: " . $order['total'] . " руб.</p>";
                        echo "<p>Дата заказа: " . $order['created_at'] . "</p>";
                        echo "<p>Товары: " . implode(', ', array_map(function($item) { return $item['name'] . ' x' . $item['quantity']; }, json_decode($order['items'], true))) . "</p>";
                        // Добавляем кнопку удаления
                        echo "<button class='delete-order-btn' data-order-id='" . $order['id'] . "'>Удалить заказ</button>";
                        echo "<hr>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>У вас нет заказов.</p>";
                }
            } else {
                echo "Данные о пользователе не найдены.";
            }
        } catch (PDOException $e) {
            echo "Ошибка при получении данных о пользователе: " . $e->getMessage();
        }
        ?>
        <form action="src/logout.php" method="post">
            <button class="clos_button" type="submit">Выход</button>
        </form>
    </div>
</div>
<footer class="footer" style='border-radius: 10px;'>
  <div class="footer-container">
      <div class="footer-section">
          <h3>Контакты</h3>
          <p>Телефон: +7 (XXX) XXX-XX-XX</p>
          <p>Email: example@example.com</p>
          <p>Адрес: ул. Примерная, д. 123</p>
      </div>
      <div class="footer-section">
          <h3>Полезные ссылки</h3>
          <ul>
              <li><a href="about_us.html">О нас</a></li>
              <li><a href="user.php">Личный кабинет</a></li>
              <li><a href="#">Условия использования</a></li>
              <li><a href="#">Политика конфиденциальности</a></li>
          </ul>
      </div>
      <div class="footer-section">
          <h3>Социальные сети</h3>
          <ul>
              <li><a href="#">Telegram</a></li>
              <li><a href="#">Вконтакте</a></li>
              <li><a href="#">Instagram</a></li>
          </ul>
      </div>
  </div>
  <div class="copyright">
      <p>&copy; 2024 Все права защищены</p>
  </div>
</footer>
<script src="Скрипты/product.js"></script>
<script src="Скрипты/catalog.js"></script>
<script src="Скрипты/basket2.js"></script>
<script src="Скрипты/delete_orders.js"></script>
</body>
</html>
