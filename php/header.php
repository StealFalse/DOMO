<noscript>Пожалуйства включите JS в своем браузере</noscript>
<header>
    <div class="left-header">
        <a href="index.php">
            <img src="image/logo.png" alt="Логотип">
            DOMO
        </a>
    </div>
    <?php
        if($_SESSION['user_role'] == "admin") {
        ?>
    <div class="right-header">
        <a href="profile.php?add_product=1">Добавить товар</a>
        <a href="profile.php?add_user=1">Добавить пользователя</a>
        <a href="profile.php">Админ-панель</a>
    </div>
    <?php } else {?>
    <div class="right-header">
        <a href="catalog.php">Каталог</a>
        <a href="basket.php">Корзина</a>
        <a href="support.php">Поддержка</a>
        <a href="profile.php">Профиль</a>
    </div>
    <?php }?>
</header>