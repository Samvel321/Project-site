<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="CSS/header.css">
    <link rel="stylesheet" href="CSS/karusel.css">
    <link rel="stylesheet" href="CSS/Cartochka.css">
    <link rel="stylesheet" href="CSS/footer.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
</head>
<body style='font-family: Open Sans, sans-serif;'>
  <header>
        <a href="Main_page.php"><img class="logo" src="Photo/logo.png"></a>
        <!-- Кнопка "Каталог" -->
        <button class="catalog-button" onclick="openCatalog()"><span>Каталог</span></button>
     <!-- Модальное окно с авторизацией -->
    <div id="catalogModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCatalog()">&times;</span>
            <!-- Сюда можно вставить содержимое каталога товаров -->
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
        <button class="entrance-button" onclick="openEntrance()"><span>Войти</span></button>
        <!-- Модальное окно с регистрацией -->
       <div id="catalogModal1" class="modal">
           <div class="modal-content1">
               <span class="close" onclick="closeEntrance()">&times;</span>
               <h2>ВХОД</h2><br>
               <form action="src\actions\login.php" method="post">
                    <label for="email">Email:</label>
                    <input type="email" name="email" placeholder="Введите email"><br>
                    <label for="password">Пароль:</label>
                    <input type="password" name="password" placeholder="Введите пароль"><br>
                    <button type="submit" class="modal-button"><span>Войти</span></button><br>
                </form>
               <button class="modal-button" onclick="openRegister()"><span>Зарегистрироваться</span></button>
           </div>
       </div>
       <div id="catalogModal2" class="modal">
    <div class="modal-content1">
        <span class="close" onclick="closeRegister()">&times;</span>
        <h2>Регистрация</h2><br>
        <form id="registerForm" action="src\actions\register.php" method="post" enctype="multipart/form-data">
            <label for="name">ФИО:</label>
            <input name='name' id="name" placeholder="Введите ФИО" required><br>
            <label for="email">Email:</label>
            <input type="email" name='email' id="email" placeholder="Введите email" required><br>
            <label for="password">Пароль:</label>
            <input type="password" name='password' id="password" placeholder="Придумайте пароль" required><br>
            <div class="checkbox-container">
                <input id="terms" type="checkbox" onchange="toggleRegisterButton()">
                <label for="terms">Я согласен с <a href="#">условиями использования</a></label>
            </div><br>
            <button id="registerButton" type="submit" class="modal-button" disabled><span>Зарегистрироваться</span></button><br>
        </form>
        <div id="registerMessage"></div>
    </div>
</div>

  </header>

<div class="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <a href="Main_page.php"><img src="Photo/1karousel.jpg" alt="Image 1"></a>
      </div>
      <div class="carousel-item">
      <a href="Paints.php"><img src="Photo/2karousel.jpg" alt="Image 2"></a>
      </div>
      <div class="carousel-item">
      <a href="Building_materials.php"><img src="Photo/3karousel.jpg" alt="Image 3"></a>
      </div>
    </div>
    <button class="carousel-control prev">&#10094;</button>
    <button class="carousel-control next">&#10095;</button>
</div>

<h2>Различные товары:</h2>
 <!-- Добавляем сетку карточек для товаров стройматериалов -->
 <!-- Начало блока с классом product-grid -->
<div class="product-grid">
    <?php 
    // Включаем отчеты об ошибках и исключениях для MySQLi
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    // Устанавливаем уровень отчетности об ошибках для PHP
    error_reporting(E_ERROR | E_PARSE);
    // Регистрируем автозагрузчик классов
    spl_autoload_register(function ($class) {
        include 'classes/' . $class . '.php';
    });
    // Получаем экземпляр объекта для подключения к БД
    $PDO = PdoConnect::getInstance();

    // Выполняем запрос к БД для получения списка товаров
    $result = $PDO->PDO->query("
        SELECT * FROM `various_products`
    ");
    // Инициализируем массив для хранения информации о товарах
    $products = array();
    // Перебираем результаты запроса и добавляем информацию о товарах в массив
    while ($productInfo = $result->fetch()){
        $products[] = $productInfo;
    }
    // Перебираем массив товаров и выводим карточки товаров
    foreach ($products as $product):?>
        <!-- Выводим карточку товара -->
<div class="product-card" data-id="<?=$product['id']?>">
    <!-- Выводим изображение товара -->
    <a href="product.php?id=<?=$product['id']?>"><img src='<?=$product['image']?>'></a>
    <!-- Выводим название товара -->
    <h3><?=$product['name']?></h3>
    <!-- Выводим цену товара -->
    <p class="price">Цена: <?=$product['price']?> руб.</p>
    <!-- Выводим описание товара -->
    <p class="description">Описание товара: <br><?=$product['description']?></p>
    <!-- Кнопка для добавления товара в корзину -->
    <button class="add-to-cart" onclick="addToCart(<?=$product['id']?>, '<?=$product['name']?>', <?=$product['price']?>, '<?=$product['image']?>', '<?=$product['description']?>')">Добавить в корзину</button>

</div>
        <?endforeach; ?>
</div>
<!-- Конец блока с классом product-grid -->

  
<div class="carousel">
<div class="carousel-inner">
  <div class="carousel-item active">
    <a href="remont.html"><img src="Photo/remont.png" alt="Image 1"></a>
  </div>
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
    <script src="Скрипты/catalog.js"></script>
    <script src="Скрипты/karusel.js"></script>
    <script src="Скрипты/basket.js"></script>
</body>
</html>