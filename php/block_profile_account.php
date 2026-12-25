        <?php if(empty($_SESSION['user_id'])) { ?>
        <div class="profile-block">
            <div class="image-profile-left">
                <img src="image/sofa_compact.jpg" alt="Диван">
            </div>
            <?php
                if (empty($noPasswordBut) && empty($noLogBut)) {
            ?>
            <div class="login-form">
                <p>Вход в аккаунт</p>
                <form method="POST" id="authForm">
                    <?php
                    if(!empty($correctLog)) {
                        echo '<p class="correct-message-form">Вы успешно вошли в аккаунт</p>';
                    }
                    ?>
                    <label for="loginOrPhone">Логин или номер телефона</label>
                    <?php
                    if(!empty($errorLog)) {
                        echo '<p class="error-message-form">Пользователя с такими данными не существует</p>';
                    }
                    ?>
                    <input type="text" name="loginOrPhone" id="loginOrPhone" placeholder="ivanIvanov123"
                        pattern="(?=.*[a-zA-Z])[a-zA-Z0-9_\-]{3,20}|8[0-9]{10}"
                        title="Логин (3-20 латинских символов, минимум 1 буква) или телефон в формате 89956104444"
                        value="<?php echo isset($_POST['loginOrPhone']) ? htmlspecialchars($_POST['loginOrPhone']) : ''; ?>"
                        required>

                    <label for="password">Пароль</label>
                    <?php
                    if(!empty($errorPassword)) {
                        echo '<p class="error-message-form">Неверный пароль</p>';
                    }
                    ?>
                    <input type="password" name="password" id="password" placeholder="********" minlength="8"
                        maxlength="32" required>

                    <button type="submit" class="login-button" id="logBut" name="logBut">Войти</button>
                </form>
                <form method="POST">
                    <div class="buttons-form">
                        <button type="submit" id="noLogBut" name="noLogBut" formnovalidate>Нет аккаунта</button>
                        <button type="submit" id="noPasswordBut" name="noPasswordBut" formnovalidate>Забыли
                            пароль</button>
                    </div>
                </form>
            </div>
            <?php
                } elseif ($noLogBut == True) {
            ?>
            <div class="login-form">
                <p>Регистрация</p>
                <form method="POST" id="regForm">
                    <?php
                    if(!empty($registerError)) {
                        echo '<p class="error-message-form">Ошибка регистрации, повторите позже</p>';
                    }
                    ?>
                    <?php
                    if(!empty($correctReg)) {
                        echo '<p class="correct-message-form">Аккаунт успешно создан</p>';
                    }
                    ?>
                    <label for="login">Логин</label>
                    <?php
                    if(!empty($errorLog)) {
                        echo '<p class="error-message-form">Данный логин занят</p>';
                    }
                    ?>
                    <input type="text" name="login" id="login" placeholder="ivanIvanov123"
                        pattern="(?=.*[a-zA-Z])[a-zA-Z0-9_\-]{3,20}"
                        title="От 3 до 20 символов: латинские буквы (минимум одна), цифры, дефис или нижнее подчёркивание"
                        value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" required>

                    <label for="password">Пароль</label>
                    <?php
                    if(!empty($errorPass)) {
                        echo '<p class="error-message-form">Введенные пароли не совпадают</p>';
                    }
                    ?>
                    <input type="password" name="password" id="password" placeholder="********"
                        pattern="(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])[a-zA-Z0-9!@#$%^&*_\-]{8,32}"
                        title="От 8 до 32 символов: минимум одна заглавная, одна строчная латинская буква и одна цифра"
                        required>

                    <label for="repassword">Повторите пароль</label>
                    <input type="password" name="repassword" id="repassword" placeholder="********"
                        pattern="(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])[a-zA-Z0-9!@#$%^&*_\-]{8,32}"
                        title="Повторите пароль в том же формате" required>

                    <label for="secret_word">Секретное слово для восстановления</label>
                    <input type="text" name="secret_word" id="secret_word" placeholder="Banan"
                        pattern="[а-яА-ЯёЁa-zA-Z0-9]{3,30}"
                        title="От 3 до 30 букв (русских или латинских) или цифр без пробелов"
                        value="<?php echo isset($_POST['secret_word']) ? htmlspecialchars($_POST['secret_word']) : ''; ?>"
                        required>

                    <label for="fio">Фамилия Имя Отчество</label>
                    <input type="text" name="fio" id="fio" placeholder="Иванов Иван Иванович"
                        pattern="[А-ЯЁ][а-яё]{1,30}(-[А-ЯЁ][а-яё]{1,30})? [А-ЯЁ][а-яё]{1,30}( [А-ЯЁ][а-яё]{1,30})?"
                        title="Введите Фамилию Имя Отчество кириллицей с заглавных букв через один пробел"
                        value="<?php echo isset($_POST['fio']) ? htmlspecialchars($_POST['fio']) : ''; ?>" required>

                    <label for="address">Адрес</label>
                    <input type="text" name="address" id="address" placeholder="Иркутск, ул. Сибирская 15, кв. 22"
                        pattern="(?=.*[а-яА-ЯёЁ])[а-яА-ЯёЁ0-9\s.,/\-№]{10,150}"
                        title="От 10 до 150 символов: обязательно наличие букв, допускаются цифры и знаки (.,/-№)"
                        value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>"
                        required>

                    <label for="phone">Номер телефона</label>
                    <?php
                    if(!empty($errorPhone)) {
                        echo '<p class="error-message-form">Данный номер телефона занят</p>';
                    }
                    ?>
                    <input type="tel" name="phone" id="phone" placeholder="89956104444" pattern="8[0-9]{10}"
                        maxlength="11" title="Строго 11 цифр начиная с 8 (например: 89956104444)"
                        value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>

                    <label for="email">Почта</label>
                    <?php
                    if(!empty($errorEmail)) {
                        echo '<p class="error-message-form">Данная почта занята</p>';
                    }
                    ?>
                    <input type="email" name="email" id="email" placeholder="ivanovivan1999@gmail.com"
                        pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}"
                        title="Введите корректный email (например: name@domain.ru)"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>

                    <button type="submit" class="login-button" id="regBut" name="regBut">Создать аккаунт</button>
                </form>
                <form method="POST">
                    <div class="buttons-form">
                        <button type="submit" id="prevBut" name="prevBut" formnovalidate>Назад</button>
                    </div>
                </form>
            </div>
            <?php
                } elseif ($noPasswordBut == True) {
            ?>
            <div class="login-form">
                <p>Восстановление пароля</p>
                <form method="POST" id="resetForm">
                    <?php
                    if(!empty($errorReset)) {
                        echo '<p class="error-message-form">Ошибка смены пароля, повторите позже</p>';
                    }
                    ?>
                    <?php
                    if(!empty($correctReset)) {
                        echo '<p class="correct-message-form">Вы успешно сменили пароль</p>';
                    }
                    ?>
                    <label for="loginOrPhone">Логин или номер телефона</label>
                    <?php
                    if(!empty($errorLog)) {
                        echo '<p class="error-message-form">Пользователя с такими данными не существует</p>';
                    }
                    ?>
                    <input type="text" name="loginOrPhone" id="loginOrPhone" placeholder="ivanIvanov123"
                        pattern="(?=.*[a-zA-Z])[a-zA-Z0-9_\-]{3,20}|8[0-9]{10}"
                        title="Логин (3-20 латинских символов, минимум 1 буква) или телефон в формате 89956104444"
                        value="<?php echo isset($_POST['loginOrPhone']) ? htmlspecialchars($_POST['loginOrPhone']) : ''; ?>"
                        required>

                    <label for="secret_word">Секретное слово</label>
                    <?php
                    if(!empty($errorSecretWord)) {
                        echo '<p class="error-message-form">Секретное слово не совпадает</p>';
                    }
                    ?>
                    <input type="text" name="secret_word" id="secret_word" placeholder="Banan"
                        pattern="[а-яА-ЯёЁa-zA-Z0-9]{3,30}" title="От 3 до 30 букв или цифр без пробелов"
                        value="<?php echo isset($_POST['secret_word']) ? htmlspecialchars($_POST['secret_word']) : ''; ?>"
                        required>

                    <label for="newPassword">Новый пароль</label>
                    <?php
                    if(!empty($errorRePass)) {
                        echo '<p class="error-message-form">Введенные пароли не совпадают</p>';
                    }
                    ?>
                    <input type="password" name="newPassword" id="newPassword" placeholder="********"
                        pattern="(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])[a-zA-Z0-9!@#$%^&*_\-]{8,32}"
                        title="От 8 до 32 символов: минимум одна заглавная, одна строчная латинская буква и одна цифра"
                        required>

                    <label for="newRePassword">Повторите пароль</label>
                    <input type="password" name="newRePassword" id="newRePassword" placeholder="********"
                        pattern="(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])[a-zA-Z0-9!@#$%^&*_\-]{8,32}"
                        title="Повторите пароль в том же формате" required>

                    <button type="submit" class="login-button" id="resetPasswordBut" name="resetPasswordBut">Сменить
                        пароль</button>
                </form>
                <form method="POST">
                    <div class="buttons-form">
                        <button type="submit" id="prevBut" name="prevBut" formnovalidate>Назад</button>
                    </div>
                </form>
            </div>
            <?php
                }
            ?>
        </div>
        <?php } else {?>
        <h2 class="title-text-profile-top">Личный кабинет</h2>
        <p class="title-text-profile-bot">Управляйте профилем и заказами</p>
        <div class="block-profile-auth">
            <div class="block-profile-auth-left">
                <img src="image/avatar.png" alt="Аватарка">
                <p class="title-text-profile-fio"><?php echo $_SESSION['user_fio']; ?></p>
                <p class="title-text-profile-email"><?php echo $_SESSION['user_email']; ?></p>
                <form method="POST" class="edit-profile-modal-form">
                    <button type="submit" name="editProfileModal" id="editProfileModal">Изменить профиль</button>
                </form>
                <hr>
                <?php
                $userId = $_SESSION['user_id'];

                $sqlCountOrders = "SELECT COUNT(*) as total_orders FROM orders WHERE user_id = ?";
                $stmtCountOrders = $conn->prepare($sqlCountOrders);
                $stmtCountOrders->bind_param('i', $userId);
                $stmtCountOrders->execute();
                $resCountOrders = $stmtCountOrders->get_result()->fetch_assoc();
                $countOrders = $resCountOrders['total_orders'];

                $sqlCountBasket = "SELECT SUM(quantity) as total_basket FROM basket WHERE user_id = ?";
                $stmtCountBasket = $conn->prepare($sqlCountBasket);
                $stmtCountBasket->bind_param('i', $userId);
                $stmtCountBasket->execute();
                $resCountBasket = $stmtCountBasket->get_result()->fetch_assoc();
                $countBasket = $resCountBasket['total_basket'] ?? 0;
                ?>
                <div class="block-profile-inf">
                    <div class="block-profile-inf-details">
                        <h2><?php echo $countOrders; ?></h2>
                        <p>Заказы</p>
                    </div>
                    <div class="block-profile-inf-details">
                        <h2><?php echo $countBasket; ?></h2>
                        <p>Товары в корзине</p>
                    </div>
                </div>
                <hr>
                <form method="POST" class="exit-profile-modal">
                    <button type="submit" name="exitAc" id="exitAc"
                        onclick="return confirm('Вы уверены что хотите выйти из аккаунта?');">Выйти</button>
                </form>
            </div>
            <?php include 'php/block_profile_orders.php'; ?>
        </div>
        <?php } ?>