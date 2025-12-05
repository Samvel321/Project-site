function displayCartItems() {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var cartItemsContainer = document.getElementById('cartItems');

    // Очищаем контейнер перед отображением новых товаров
    cartItemsContainer.innerHTML = '';

    cart.forEach(function(item, index) {
        var itemElement = document.createElement('div');
        itemElement.classList.add('cart-item');

        var imageElement = document.createElement('img');
        imageElement.src = item.image;
        itemElement.appendChild(imageElement);

        var nameElement = document.createElement('h3');
        nameElement.textContent = item.name;
        itemElement.appendChild(nameElement);

        var priceElement = document.createElement('p');
        priceElement.textContent = 'Цена: ' + item.price + ' руб.';
        itemElement.appendChild(priceElement);

        var descriptionElement = document.createElement('p');
        descriptionElement.textContent = 'Описание товара: ' + item.description;
        itemElement.appendChild(descriptionElement);
        
        var removeButton = document.createElement('button');
        removeButton.textContent = 'Удалить';
        // Передаем индекс напрямую в функцию removeFromCart при создании кнопки удаления
        removeButton.onclick = function() {
            removeFromCart(index);
        };

        itemElement.appendChild(removeButton);
        cartItemsContainer.appendChild(itemElement);
    });
}

function calculateTotalPrice() {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var totalPrice = 0;

    // Проходимся по всем товарам в корзине и складываем их цены
    cart.forEach(function(item) {
        totalPrice += parseFloat(item.price);
    });

    return totalPrice.toFixed(2); // Возвращаем общую сумму с округлением до двух знаков после запятой
}


function removeFromCart(index) {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    // Удаляем товар из корзины по индексу
    cart.splice(index, 1);
    // Обновляем корзину в localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    // Перерисовываем корзину на странице
    displayCartItems();
    
    // Обновляем общую стоимость
    updateTotalPrice();
}

// Функция для обновления общей стоимости
function updateTotalPrice() {
    // Вызываем функцию calculateTotalPrice() и обновляем содержимое элемента с id 'totalPrice'
    document.getElementById('totalPrice').textContent = calculateTotalPrice();
}

// Вызываем функцию calculateTotalPrice() и обновляем содержимое элемента с id 'totalPrice'
document.getElementById('totalPrice').textContent = calculateTotalPrice();
// Вызываем функцию при загрузке страницы, чтобы отобразить товары в корзине
displayCartItems();
