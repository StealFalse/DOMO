<?php include 'php/connect.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domo</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="image/logo.png" type="image/png">
</head>

<body>
    <?php include 'php/header.php'; ?>
    <main>
        <div class="slider-hero">
            <div class="mask-slider-hero">
                <div class="image-slider-hero">
                    <img src="image/slider_hero_image_one.png" alt="Изображение 1">
                </div>
                <div class="image-slider-hero">
                    <img src="image/slider_hero_image_two.png" alt="Изображение 2">
                </div>
            </div>
        </div>
        <h2 class="title-text-h2">Категории</h2>
        <div class="grid-category">
            <div class="grid-category-card">
                <img src="image/category_divani.png" alt="Диваны">
                <p class="grid-category-card-text">Диваны</p>
            </div>
            <div class="grid-category-card">
                <img src="image/category_shkafi.png" alt="Шкафы">
                <p class="grid-category-card-text">Шкафы</p>
            </div>
            <div class="grid-category-card">
                <img src="image/category_tables.png" alt="Столы">
                <p class="grid-category-card-text">Столы</p>
            </div>
            <div class="grid-category-card">
                <img src="image/category_beds.png" alt="Кровати">
                <p class="grid-category-card-text">Кровати</p>
            </div>
            <div class="grid-category-card">
                <img src="image/category_comods.png" alt="Комоды">
                <p class="grid-category-card-text">Комоды</p>
            </div>
            <div class="grid-category-card">
                <img src="image/category_kitchens.png" alt="Кухня">
                <p class="grid-category-card-text">Кухня</p>
            </div>
            <div class="grid-category-card">
                <img src="image/category_kids.png" alt="Детская">
                <p class="grid-category-card-text">Детская</p>
            </div>
            <div class="grid-category-card">
                <img src="image/category_decors.png" alt="Декор">
                <p class="grid-category-card-text">Декор</p>
            </div>
        </div>
        <h2 class="title-text-h2">Идеи для вдохновения</h2>
        <div class="ideas">
            <div class="ideas-block-left">
                <img src="image/ideas_one.png" alt="Идея">
                <p class="ideas-text"><strong>«Современный лофт с характером»</strong><br><br>
                    Гармония тёмных матовых фасадов и тёплого дерева. Просторная кухня-гостиная, где каждая деталь — от
                    стильного оранжевого кресла до лаконичных светильников — создаёт идеальное пространство для жизни и
                    встреч с близкими.</p>
            </div>
            <div class="ideas-block-right">
                <p class="ideas-text"><strong>«Нежный минимализм с акцентами»</strong><br><br>
                    Гармония света и мягких оттенков. Просторная гостиная, где розовый диван с пушистым плюшем, латунные
                    детали и воздушные пастельные шторы создают идеальное пространство для спокойного отдыха и утреннего
                    кофе.</p>
                <img src="image/ideas_two.png" alt="Идея">
            </div>
            <div class="ideas-block-left">
                <img src="image/ideas_three.png" alt="Идея">
                <p class="ideas-text"><strong>«Уютная эклектика»</strong><br><br>
                    Сочетание брутальной кирпичной стены и современных глянцевых фасадов. Просторная гостиная-кухня, где
                    мягкий диван в окружении ярких подушек и уютный обеденный остров создают идеальное пространство для
                    неспешных вечеров и встреч с друзьями.</p>
            </div>
        </div>
        <h2 class="title-text-h2">Адреса магазинов</h2>
        <div class="grid-address">
            <div class="grid-address-card">
                <p class="grid-address-card-text-one">Иркутск, Верхняя набережная</p>
                <p class="grid-address-card-text-two">Иркутск, бульвар Гагарина, 24</p>
                <a class="grid-address-card-text-three" href="javascript:void(0)"
                    onclick="copy_address('+7 (914) 892-31-10')"><i class="fas fa-phone"></i>+7 (914) 892-31-10</a>
                <a class="grid-address-card-text-three" href="https://yandex.ru/maps/-/CXwlYNpc"><i
                        class="fas fa-map-marker-alt"></i>Яндекс.Карты</a>
                <p class="grid-address-card-text-three-times"><i class="fas fa-clock"></i>10:00 - 21:00</p>
            </div>
            <div class="grid-address-card">
                <p class="grid-address-card-text-one">Иркутск, Модный квартал</p>
                <p class="grid-address-card-text-two">Иркутск, улица Верхняя набережная, 10</p>
                <a class="grid-address-card-text-three" href="javascript:void(0)"
                    onclick="copy_address('+7 (3952) 45-67-89')"><i class="fas fa-phone"></i>+7 (3952) 45-67-89</a>
                <a class="grid-address-card-text-three" href="https://yandex.ru/maps/-/CXwlaZmW"><i
                        class="fas fa-map-marker-alt"></i>Яндекс.Карты</a>
                <p class="grid-address-card-text-three-times"><i class="fas fa-clock"></i>10:00 - 22:00</p>
            </div>
            <div class="grid-address-card">
                <p class="grid-address-card-text-one">Иркутск, Светофор</p>
                <p class="grid-address-card-text-two">Иркутск, улица Академическая, 28</p>
                <a class="grid-address-card-text-three" href="javascript:void(0)"
                    onclick="copy_address('+7 (902) 511-44-55')"><i class="fas fa-phone"></i>+7 (902) 511-44-55</a>
                <a class="grid-address-card-text-three" href="https://yandex.ru/maps/-/CXwlaHmK"><i
                        class="fas fa-map-marker-alt"></i>Яндекс.Карты</a>
                <p class="grid-address-card-text-three-times"><i class="fas fa-clock"></i>09:00 - 19:00</p>
            </div>
            <div class="grid-address-card">
                <p class="grid-address-card-text-one">Иркутск, Дом Мебели</p>
                <p class="grid-address-card-text-two">Иркутск, улица Байкальская, 122</p>
                <a class="grid-address-card-text-three" href="javascript:void(0)"
                    onclick="copy_address('+7 (3952) 70-80-90')"><i class="fas fa-phone"></i>+7 (3952) 70-80-90</a>
                <a class="grid-address-card-text-three" href="https://yandex.ru/maps/-/CXwleF-0"><i
                        class="fas fa-map-marker-alt"></i>Яндекс.Карты</a>
                <p class="grid-address-card-text-three-times"><i class="fas fa-clock"></i>10:00 - 20:00</p>
            </div>
            <div class="grid-address-card">
                <p class="grid-address-card-text-one">Иркутск, Мебель-Сити</p>
                <p class="grid-address-card-text-two">Иркутск, улица Розы Люксембург, 152</p>
                <a class="grid-address-card-text-three" href="javascript:void(0)"
                    onclick="copy_address('+7 (983) 401-22-33')"><i class="fas fa-phone"></i>+7 (983) 401-22-33</a>
                <a class="grid-address-card-text-three" href="https://yandex.ru/maps/-/CXwle-nG"><i
                        class="fas fa-map-marker-alt"></i>Яндекс.Карты</a>
                <p class="grid-address-card-text-three-times"><i class="fas fa-clock"></i>09:00 - 20:00</p>
            </div>
        </div>
    </main>
    <?php include 'php/footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>