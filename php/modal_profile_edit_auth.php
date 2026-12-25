<?php if (isset($_POST['editProfileModal']) || isset($_POST['editProfileBtn'])) { ?>
        <div class="edit-profile-modal">
            <div class="edit-profile-modal-inf">
                <p>Редактирование</p>
                <?php if(!empty($successMessage)) echo '<p class="correct-message-form">Профиль успешно обновлен</p>'; ?>
                <form method="POST">
                    <form method="POST">
                        <label for="login">Логин</label>
                        <?php
                    if(!empty($errorLog)) {
                        echo '<p class="error-message-form">Данный логин занят</p>';
                    }
                    ?>
                        <input type="text" name="login" id="login" placeholder="ivanIvanov123"
                            pattern="(?=.*[a-zA-Z])[a-zA-Z0-9_\-]{3,20}"
                            title="От 3 до 20 символов: латинские буквы (минимум одна), цифры, дефис или нижнее подчёркивание"
                            value="<?php echo $_SESSION['user_login']; ?>" required>

                        <label for="password">Новый пароль (необязательно)</label>
                        <?php
                    if(!empty($errorPass)) {
                        echo '<p class="error-message-form">Введенные пароли не совпадают</p>';
                    }
                    ?>
                        <input type="password" name="password" id="password"
                            placeholder="Оставьте пустым, чтобы не менять"
                            pattern="(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])[a-zA-Z0-9!@#$%^&*_\-]{8,32}"
                            title="От 8 до 32 символов: минимум одна заглавная, одна строчная латинская буква и одна цифра">

                        <label for="repassword">Повторите новый пароль</label>
                        <input type="password" name="repassword" id="repassword"
                            pattern="(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])[a-zA-Z0-9!@#$%^&*_\-]{8,32}"
                            title="Повторите пароль в том же формате">

                        <label for="secret_word">Секретное слово для восстановления</label>
                        <input type="text" name="secret_word" id="secret_word" placeholder="Banan"
                            pattern="[а-яА-ЯёЁa-zA-Z0-9]{3,30}"
                            title="От 3 до 30 букв (русских или латинских) или цифр без пробелов"
                            value="<?php echo $_SESSION['user_secret_word']; ?>" required>

                        <label for="fio">Фамилия Имя Отчество</label>
                        <input type="text" name="fio" id="fio" placeholder="Иванов Иван Иванович"
                            pattern="[А-ЯЁ][а-яё]{1,30}(-[А-ЯЁ][а-яё]{1,30})? [А-ЯЁ][а-яё]{1,30}( [А-ЯЁ][а-яё]{1,30})?"
                            title="Введите Фамилию Имя Отчество кириллицей с заглавных букв через один пробел"
                            value="<?php echo $_SESSION['user_fio']; ?>" required>

                        <label for="address">Адрес</label>
                        <input type="text" name="address" id="address" placeholder="Иркутск, ул. Сибирская 15, кв. 22"
                            pattern="(?=.*[а-яА-ЯёЁ])[а-яА-ЯёЁ0-9\s.,/\-№]{10,150}"
                            title="От 10 до 150 символов: обязательно наличие букв, допускаются цифры и знаки (.,/-№)"
                            value="<?php echo $_SESSION['user_address']; ?>" required>

                        <label for="phone">Номер телефона</label>
                        <?php
                    if(!empty($errorPhone)) {
                        echo '<p class="error-message-form">Данный номер телефона занят</p>';
                    }
                    ?>
                        <input type="tel" name="phone" id="phone" placeholder="89956104444" pattern="8[0-9]{10}"
                            maxlength="11" title="Строго 11 цифр начиная с 8 (например: 89956104444)"
                            value="<?php echo $_SESSION['user_phone']; ?>" required>

                        <label for="email">Почта</label>
                        <?php
                    if(!empty($errorEmail)) {
                        echo '<p class="error-message-form">Данная почта занята</p>';
                    }
                    ?>
                        <input type="email" name="email" id="email" placeholder="ivanovivan1999@gmail.com"
                            pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}"
                            title="Введите корректный email (например: name@domain.ru)"
                            value="<?php echo $_SESSION['user_email']; ?>" required>
                        <button type="submit" class="edit-profile-btn" id="editProfileBtn"
                            name="editProfileBtn">Изменить</button>
                        <button type="submit" class="exit-edit-profile-btn" id="exitEditProfileModal"
                            name="exitEditProfileModal" formnovalidate>Выйти</button>
                    </form>
            </div>
        </div>
        <?php } 
