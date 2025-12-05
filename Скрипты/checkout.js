document.getElementById('orderForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const fio = document.getElementById('fio').value;
    const phone = document.getElementById('phone').value;
    const email = document.getElementById('email').value;
    const comment = document.getElementById('comment').value;
    const totalPrice = document.getElementById('totalPrice').innerText;
    const cartItems = JSON.parse(localStorage.getItem('cart')) || [];

    const orderData = {
        fio,
        phone,
        email,
        comment,
        total: totalPrice,
        items: cartItems
    };

    try {
        const response = await fetch('src/actions/checkout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(orderData)
        });

        const result = await response.json();

        if (result.success) {
            document.getElementById('orderNumber').innerText = result.orderNumber;
            document.getElementById('orderDate').innerText = result.orderDate;
            document.getElementById('orderTotal').innerText = totalPrice;
            document.getElementById('orderForm').style.display = 'none';
            document.getElementById('orderConfirmation').style.display = 'block';
            localStorage.removeItem('cart');
        } else {
            alert('Ошибка при размещении заказа: ' + result.message);
        }
    } catch (error) {
        console.error('Ошибка:', error);
        alert('При оформлении заказа произошла ошибка.');
    }
});
