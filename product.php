<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="CSS/product.css">
    <link rel="stylesheet" href="CSS/header.css">
    <link rel="stylesheet" href="CSS/footer.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Товар</title>
</head>
<body style='font-family: Open Sans, sans-serif;'>
<header>
    <a href="Main_page.php"><img class="logo" src="Photo/logo.png"></a>
    <!-- Кнопка "Каталог" -->
    <button class="catalog-button" onclick="openCatalog()"><span>Каталог</span></button>
    <!-- Модальное окно с каталогом товаров -->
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
    <!-- Модальное окно с каталогом товаров -->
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
<div class="product-container">
<?php
// Подключаем файл с подключением к базе данных и автозагрузкой классов
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    // Устанавливаем уровень отчетности об ошибках для PHP
    error_reporting(E_ERROR | E_PARSE);
    // Регистрируем автозагрузчик классов
    spl_autoload_register(function ($class) {
        include 'classes/' . $class . '.php';
    });

    $PDO = PdoConnect::getInstance();

$result = $PDO->PDO->query("
SELECT * FROM `product`
");
// Инициализируем массив для хранения информации о товарах
$products = array();
// Перебираем результаты запроса и добавляем информацию о товарах в массив
while ($productInfo = $result->fetch()){
$products[] = $productInfo;
}
// Проверяем, передан ли идентификатор товара в URL
if(isset($_GET['id'])) {
    // Получаем идентификатор товара из URL
    $id = $_GET['id'];
}
    // Запрашиваем информацию о товаре из базы данных

    $query = 'SELECT * FROM products WHERE id = "'.$_GET['product'].'"';
?>
 <?foreach ($products as $product):
    if ($product['id'] == $id):?>
        <div class="product-images">
        <img class="product-image" src='<?=$product['image1']?>' alt="Product Image 1"><br>
        <img class="product-image" src='<?=$product['image2']?>' alt="Product Image 2"><br>
        <img class="product-image" src='<?=$product['image3']?>' alt="Product Image 3">
        <!-- Add more images here -->
    </div>
    <div class="product-details">
        <div class="main-product-image">
            <img class="main-image" src='<?=$product['image']?>' alt="Main Product Image">
        </div>
    </div>
    <div class="product-info" style='box-shadow: 0 0 5px 0px rgb(1, 81, 255);'>
        <h1 class="product-title"><?=$product['name']?></h1>
        <p class="product-price">Цена: <?=$product['price']?> руб.</p>
        <p>В наличии: <?=$product['in_stock']?> шт.</p>
        <button class="but_basket" onclick="addToCart(<?=$product['id']?>, '<?=$product['name']?>', <?=$product['price']?>, '<?=$product['image']?>')">Добавить в корзину</button>
    </div>
</div>  
        <div class="product-info1"  style='box-shadow: 0 0 5px 0px rgb(1, 81, 255); margin-right: 20px; border-radius: 4px;'>
            <h2 class="info-title">Характеристика:</h2>
            <ul class="characteristics"><?=$product['characteristic']?>
            </ul>
        </div>
        <div class="product-info2" style='box-shadow: 0 0 5px 0px rgb(1, 81, 255); margin-right: 20px; border-radius: 4px;'>
            <h2 class="info-title">Описание:</h2>
            <p class="description"><?=$product['description']?></p>
        </div>
        
<?php endif; endforeach;?>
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
</body>
</html>
