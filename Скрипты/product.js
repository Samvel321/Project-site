const productImages = document.querySelectorAll('.product-image');
const mainImage = document.querySelector('.main-image');

// При клике на маленькое изображение меняем основное изображение
productImages.forEach(image => {
    image.addEventListener('click', () => {
        mainImage.src = image.src;
    });
});
