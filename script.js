let currentSlide = 0;
const slides = document.querySelector('.mask-slider-hero');
const totalSlides = 2;

function showSlide() {
    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
}
function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide();
}
function prevSlide() {
    currentSlide = (currentSlide - 1) % totalSlides;
    showSlide();
}
setInterval(nextSlide, 5000);

function copy_address(text) {
    navigator.clipboard.writeText(text);
    alert('Вы скопировали данный текст');
}
