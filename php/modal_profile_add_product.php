        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin' && (isset($_GET['add_product']) || isset($_POST['adminAddProduct']))) { ?>
        <div class="edit-profile-modal">
            <div class="edit-profile-modal-inf">
                <p>Добавить товар</p>
                <?php if(isset($adminAddProductSuccess)) echo $adminAddProductSuccess ? '<p class="correct-message-form">Товар успешно добавлен</p>' : '<p class="error-message-form">Ошибка добавления товара</p>'; ?>
                <form method="POST">
                    <label>Название товара</label><input type="text" name="product_name" required>
                    <label>Описание</label><textarea name="product_description" required></textarea>
                    <label>Цена</label><input type="number" name="product_price" min="1" required>
                    <label>Путь к изображению</label><input type="text" name="product_image"
                        placeholder="image/example.jpg" required>
                    <label>Тип товара</label>
                    <select name="product_type" required>
                        <option value="sofas">Диваны</option>
                        <option value="cabinets">Шкафы</option>
                        <option value="tables">Столы</option>
                        <option value="beds">Кровати</option>
                        <option value="commode">Комоды</option>
                        <option value="kitchens">Кухни</option>
                        <option value="childrens">Детская</option>
                        <option value="decors">Декор</option>
                    </select>
                    <button type="submit" class="edit-profile-btn" name="adminAddProduct">Добавить</button>
                    <a class="exit-edit-profile-btn" href="profile.php">Закрыть</a>
                </form>
            </div>
        </div>
        <?php } ?>