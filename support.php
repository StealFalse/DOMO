<?php include 'php/connect.php'; ?>
<?php include 'php/logic_support.php'; ?>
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
        <h2 class="title-text-profile-top">Служба поддержки DOMO</h2>
        <p class="title-text-profile-bot">Мы всегда на связи. Поможем с выбором, ответим на вопросы по заказу и
            доставке.</p>
        <h2 class="title-text-profile-top">Часто задаваемые вопросы - FAQ</h2>
        <div class="block-faq">
            <div class="block-faq-card">
                <p class="block-faq-card-text-one">Вопрос 1: Как оформить заказ?</p>
                <p class="block-faq-card-text-two">Добавьте понравившиеся товары в корзину, перейдите в раздел
                    «Корзина», проверьте состав заказа и нажмите «Оформить заказ». Заполните контактные данные и адрес
                    доставки, после чего подтвердите покупку.</p>
            </div>
            <div class="block-faq-card">
                <p class="block-faq-card-text-one">Вопрос 2: Сколько стоит и как быстро происходит доставка?</p>
                <p class="block-faq-card-text-two">Стоимость доставки по Иркутску составляет 4000 ₽ независимо от
                    объема заказа. Доставка осуществляется в течение 2-3 рабочих дней.</p>
            </div>
            <div class="block-faq-card">
                <p class="block-faq-card-text-one">Вопрос 3: Вы предоставляете услуги сборки?</p>
                <p class="block-faq-card-text-two">Да, мы предоставляем услуги профессиональной сборки мебели. Стоимость
                    услуги составляет 2500 ₽. Услугу можно добавить при оформлении заказа в корзине.</p>
            </div>
            <div class="block-faq-card">
                <p class="block-faq-card-text-one">Вопрос 4: Можно ли вернуть или обменять товар?</p>
                <p class="block-faq-card-text-two">Да, в течение 14 дней с момента получения, если товар не был в
                    эксплуатации, сохранена его упаковка и фабричные ярлыки. Индивидуальные заказы (мебель под заказ)
                    возврату не подлежат.</p>
            </div>
            <div class="block-faq-card">
                <p class="block-faq-card-text-one">Вопрос 5: Сохранятся ли товары в корзине, если я закрою сайт?</p>
                <p class="block-faq-card-text-two">Да, все добавленные товары сохраняются на вашем аккаунте. Вы можете
                    закрыть вкладку, вернуться на сайт позже, и выбранная мебель останется в корзине.</p>
            </div>
        </div>
        <h2 class="title-text-profile-top">Обратная связь</h2>
        <form class="form-sup" action="support.php#form-section" method="POST" id="form-section">
            <p>Оставить заявку</p>
            <?php if(isset($_GET['success'])): ?>
            <p class="correct-message-form">Заявка успешно оставлена!</p>
            <?php endif; ?>

            <?php if(!empty($errorMessage)): ?>
            <p class="error-message-form">Ошибка, повторите позже</p>
            <?php endif; ?>
            <label for="fio">Как к вам обращаться</label>
            <input type="text" name="fio" id="fio" placeholder="Иванов Иван Иванович"
                pattern="[А-ЯЁ][а-яё]{1,30}(-[А-ЯЁ][а-яё]{1,30})? [А-ЯЁ][а-яё]{1,30}( [А-ЯЁ][а-яё]{1,30})?"
                title="Введите Фамилию Имя Отчество кириллицей с заглавных букв через один пробел" required>

            <label for="address">Адрес</label>
            <input type="text" name="address" id="address" placeholder="Иркутск, ул. Сибирская 15, кв. 22"
                pattern="(?=.*[а-яА-ЯёЁ])[а-яА-ЯёЁ0-9\s.,/\-№]{10,150}"
                title="От 10 до 150 символов: обязательно наличие букв, допускаются цифры и знаки (.,/-№)" required>

            <label for="phone">Контактная информация</label>
            <input type="tel" class="problem-input-one" name="phone" id="phone" placeholder="89956104444"
                pattern="8[0-9]{10}" maxlength="11" title="Строго 11 цифр начиная с 8 (например: 89956104444)" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="ivanovivan@gmail.com"
                pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}"
                title="Введите корректный email (например: name@domain.ru)" required>

            <label for="message">Вопросы / комментарии</label>
            <textarea name="message" id="message" placeholder="Сообщение" required></textarea>

            <div class="block-polit">
                <label for="polit">Согласен с политикой конфиденциальности</label>
                <input type="checkbox" name="polit" id="polit" required>
            </div>

            <button type="submit" id="supBut" name="supBut">Отправить</button>
        </form>
    </main>
    <?php include 'php/footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>