// Подключаем jQuery
var script = document.createElement('script');
script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
script.type = 'text/javascript';
document.getElementsByTagName('head')[0].appendChild(script);

// После успешной загрузки jQuery выполняем ваш скрипт
script.onload = function() {
    $(document).ready(function () {
        // Обработчик клика по кнопке "Удалить заказ"
        $('.delete-order-btn').click(function () {
            // Получаем ID заказа
            var orderId = $(this).data('order-id');
            
            // Отправляем AJAX запрос на сервер для удаления заказа
            $.ajax({
                type: 'POST',
                url: '../src/actions/delete_order.php',
                data: JSON.stringify({ orderId: orderId }),
                contentType: 'application/json',
                success: function (response) {
                    // Если заказ успешно удален, обновляем страницу
                    if (response.success) {
                        location.reload();
                    } else {
                        // Если произошла ошибка, выводим сообщение об ошибке
                        alert('Ошибка при удалении заказа: ' + response.message);
                    }
                },
                error: function () {
                    // В случае ошибки выводим сообщение об ошибке
                    alert('Ошибка при выполнении запроса.');
                }
            });
        });
    });
};
