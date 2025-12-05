// Когда DOM загружен, выполняется следующая функция
document.addEventListener('DOMContentLoaded', function () {
// Получаем элементы карусели и кнопки "назад" и "вперёд"
const carouselInner = document.querySelector('.carousel-inner');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');
// Устанавливаем начальное значение текущего индекса и идентификатор интервала
let currentIndex = 0;
let intervalId;
// Функция для отображения слайда по указанному индексу
function showSlide(index) {
    carouselInner.style.transform = `translateX(-${index * 100}%)`;
}
// Функция для переключения на следующий слайд
function nextSlide() {
    currentIndex = (currentIndex === carouselInner.children.length - 1) ? 0 : currentIndex + 1;
    showSlide(currentIndex);
}
// Функция для запуска автоматической карусели
function startCarousel() {
    intervalId = setInterval(nextSlide, 6000); // Переключение каждые 6 секунд
}
// Функция для остановки автоматической карусели
function stopCarousel() {
    clearInterval(intervalId);
}
// При нажатии на кнопку "назад" обновляем текущий индекс и отображаем соответствующий слайд
prevBtn.addEventListener('click', function () {
    currentIndex = (currentIndex === 0) ? carouselInner.children.length - 1 : currentIndex - 1;
    showSlide(currentIndex);
    stopCarousel(); // Останавливаем автоматическое переключение
    startCarousel(); // Возобновляем автоматическое переключение после ручного переключения
});
// При нажатии на кнопку "вперёд" переключаемся на следующий слайд
nextBtn.addEventListener('click', function () {
    nextSlide();
    stopCarousel(); // Останавливаем автоматическое переключение
    startCarousel(); // Возобновляем автоматическое переключение после ручного переключения
});
// Запускаем автоматическое переключение слайдов при загрузке страницы
startCarousel();
});
  