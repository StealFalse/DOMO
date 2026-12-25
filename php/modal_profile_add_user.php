 <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin' && (isset($_GET['add_user']) || isset($_POST['adminAddUser']))) { ?>
 <div class="edit-profile-modal">
     <div class="edit-profile-modal-inf">
         <p>Добавить пользователя</p>
         <?php if(isset($adminAddUserSuccess)) echo $adminAddUserSuccess ? '<p class="correct-message-form">Пользователь успешно добавлен</p>' : '<p class="error-message-form">Ошибка добавления пользователя</p>'; ?>
         <form method="POST">
             <label>Логин</label><input type="text" name="login" required>
             <label>Пароль</label><input type="password" name="password" required>
             <label>Секретное слово</label><input type="text" name="secret_word" required>
             <label>ФИО</label><input type="text" name="fio" required>
             <label>Адрес</label><input type="text" name="address" required>
             <label>Телефон</label><input type="tel" name="phone" required>
             <label>Email</label><input type="email" name="email" required>
             <label>Роль</label><select name="role">
                 <option value="user">user</option>
                 <option value="admin">admin</option>
             </select>
             <button type="submit" class="edit-profile-btn" name="adminAddUser">Добавить</button>
             <a class="exit-edit-profile-btn" href="profile.php">Закрыть</a>
         </form>
     </div>
 </div>
 <?php } ?>