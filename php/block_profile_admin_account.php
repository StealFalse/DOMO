        <h2 class="title-text-profile-top">Личный кабинет</h2>
        <p class="title-text-profile-bot">Управляйте профилем и заказами</p>
        <div class="block-profile-auth block-profile-auth-admin">
            <div class="block-profile-auth-left">
                <img src="image/avatar.png" alt="Аватарка">
                <p class="title-text-profile-fio"><?php echo $_SESSION['user_fio']; ?></p>
                <p class="title-text-profile-email"><?php echo $_SESSION['user_email']; ?></p>
                <form method="POST" class="edit-profile-modal-form">
                    <button type="submit" name="editProfileModal" id="editProfileModal">Изменить профиль</button>
                </form>
                <hr>
                <div class="block-profile-inf block-profile-inf-admin">
                    <p>Администратор</p>
                </div>
                <hr>
                <form method="POST" class="exit-profile-modal">
                    <button type="submit" name="exitAc" id="exitAc"
                        onclick="return confirm('Вы уверены что хотите выйти из аккаунта?');">Выйти</button>
                </form>
            </div>
        </div>
        <?php include 'php/block_profile_admin.php'; ?>