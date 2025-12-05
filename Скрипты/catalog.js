 // Функция для открытия модального окна
 function openCatalog() {
    document.getElementById("catalogModal").style.display = "block";
}

// Функция для закрытия модального окна
function closeCatalog() {
    document.getElementById("catalogModal").style.display = "none";
}

 // Функция для открытия модального окна
 function openEntrance() {
    document.getElementById("catalogModal1").style.display = "block";
}

// Функция для закрытия модального окна
function closeEntrance() {
    document.getElementById("catalogModal1").style.display = "none";
}

 // Функция для открытия модального окна
function openRegister() {
    document.getElementById("catalogModal2").style.display = "block";
}

// Функция для закрытия модального окна
function closeRegister() {
    document.getElementById("catalogModal2").style.display = "none";
}
function openOrderConfirmation() {
    document.getElementById('orderConfirmation').style.display = 'block';
}

// Функция для закрытия модального окна с информацией о заказе
function closeOrderConfirmation() {
    document.getElementById('orderConfirmation').style.display = 'none';
}
// Функция для включения/отключения кнопки регистрации
function toggleRegisterButton() {
    var termsCheckbox = document.getElementById('terms');
    var registerButton = document.getElementById('registerButton');
    registerButton.disabled = !termsCheckbox.checked;
}
