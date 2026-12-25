        <?php
            if (isset($_POST['adminEditUser']) || isset($_POST['adminUpdateUser']) || isset($_POST['adminDeleteUser'])) {
                $editUserId = isset($adminEditUserId) ? $adminEditUserId : (int) $_POST['adminEditUserId'];
                $sqlEditUser = "SELECT * FROM users WHERE id = ?";
                $stmtEditUser = $conn->prepare($sqlEditUser);
                $stmtEditUser->bind_param('i', $editUserId);
                $stmtEditUser->execute();
                $editUser = $stmtEditUser->get_result()->fetch_assoc();
            }
        ?>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin' && (isset($_POST['adminEditUser']) || isset($_POST['adminUpdateUser']) || isset($_POST['adminDeleteUser']))) { ?>
        <div class="edit-profile-modal">
            <div class="edit-profile-modal-inf">
                <p>Редактирование пользователя</p>
                <?php if(!empty($adminEditSuccess)) echo '<p class="correct-message-form">Профиль успешно обновлен</p>'; ?>
                <?php if(!empty($adminEditError)) echo '<p class="error-message-form">Пароли не совпадают</p>'; ?>
                <form method="POST">
                    <input type="hidden" name="adminEditUserId" value="<?php echo $editUserId; ?>">
                    <input type="hidden" name="user_search"
                        value="<?php echo htmlspecialchars($_POST['user_search']); ?>">
                    <label for="admin-login">Логин</label>
                    <input type="text" name="login" id="admin-login"
                        value="<?php echo htmlspecialchars($editUser['login']); ?>" required>
                    <label for="admin-password">Новый пароль (необязательно)</label>
                    <input type="password" name="password" id="admin-password"
                        placeholder="Оставьте пустым, чтобы не менять">
                    <label for="admin-repassword">Повторите новый пароль</label>
                    <input type="password" name="repassword" id="admin-repassword">
                    <label for="admin-secret-word">Секретное слово</label>
                    <input type="text" name="secret_word" id="admin-secret-word"
                        value="<?php echo htmlspecialchars($editUser['secret_word']); ?>" required>
                    <label for="admin-fio">Фамилия Имя Отчество</label>
                    <input type="text" name="fio" id="admin-fio"
                        value="<?php echo htmlspecialchars($editUser['fio']); ?>" required>
                    <label for="admin-address">Адрес</label>
                    <input type="text" name="address" id="admin-address"
                        value="<?php echo htmlspecialchars($editUser['address']); ?>" required>
                    <label for="admin-phone">Номер телефона</label>
                    <input type="tel" name="phone" id="admin-phone"
                        value="<?php echo htmlspecialchars($editUser['phone']); ?>" required>
                    <label for="admin-email">Почта</label>
                    <input type="email" name="email" id="admin-email"
                        value="<?php echo htmlspecialchars($editUser['email']); ?>" required>
                    <label for="admin-role">Роль</label>
                    <select name="role" id="admin-role" required>
                        <option value="user" <?php if($editUser['role'] == 'user') echo 'selected'; ?>>user</option>
                        <option value="admin" <?php if($editUser['role'] == 'admin') echo 'selected'; ?>>admin</option>
                    </select>
                    <button type="submit" class="edit-profile-btn" name="adminUpdateUser">Сохранить</button>
                    <?php if ((int) $editUser['id'] != (int) $_SESSION['user_id']) { ?>
                    <button type="submit" class="delete-profile-btn" name="adminDeleteUser"
                        onclick="return confirm('Удалить этого пользователя и его заказы?');" formnovalidate>Удалить
                        пользователя</button>
                    <?php } ?>
                    <?php if(!empty($adminUserDeleteError)) echo '<p class="error-message-form">Не удалось удалить пользователя</p>'; ?>
                    <button type="submit" class="exit-edit-profile-btn" name="exitAdminEditUser"
                        formnovalidate>Выйти</button>
                </form>
            </div>
        </div>
        <?php } ?>
