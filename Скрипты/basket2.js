function addToCart(productId, productName, productPrice, productImage) {
    var item = {
        id: productId,
        name: productName,
        price: productPrice,
        image: productImage
    };

    // Получаем текущую корзину из localStorage или создаем новую, если ее нет
    var cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Добавляем товар в корзину
    cart.push(item);

    // Сохраняем обновленную корзину в localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // Обновляем счетчик товаров в корзине на странице
    // Вызываем функцию calculateTotalPrice() и обновляем содержимое элемента с id 'totalPrice'
    updateCartCount(cart.length);
}

function updateCartCount(count) {
    document.getElementById('cartCount').innerText = 'Корзина: ' + count + ' товаров';
}