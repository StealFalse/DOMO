<?php
            if (isset($_POST['adminEditProduct']) || isset($_POST['adminUpdateProduct']) || isset($_POST['adminDeleteProduct'])) {
                $editProductId = isset($editProductId) ? $editProductId : (int) $_POST['adminEditProductId'];
                $sqlEditProduct = "SELECT * FROM products WHERE id = ?";
                $stmtEditProduct = $conn->prepare($sqlEditProduct);
                $stmtEditProduct->bind_param('i', $editProductId);
                $stmtEditProduct->execute();
                $editProduct = $stmtEditProduct->get_result()->fetch_assoc();
            }
        ?>
<?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin' && (isset($_POST['adminEditProduct']) || isset($_POST['adminUpdateProduct']) || isset($_POST['adminDeleteProduct']))) { ?>
<div class="edit-profile-modal">
    <div class="edit-profile-modal-inf">
        <p>Редактирование товара</p>
        <?php if(!empty($adminProductSuccess)) echo '<p class="correct-message-form">Товар успешно обновлен</p>'; ?>
        <?php if(!empty($adminProductError)) echo '<p class="error-message-form">Ошибка сохранения товара</p>'; ?>
        <?php if(!empty($adminProductDeleteError)) echo '<p class="error-message-form">Не удалось удалить товар: он может использоваться в заказах или корзине</p>'; ?>
        <form method="POST">
            <input type="hidden" name="adminEditProductId" value="<?php echo $editProductId; ?>">
            <input type="hidden" name="search_input"
                value="<?php echo htmlspecialchars($_POST['search_input'] ?? ''); ?>">
            <label for="product-name">Название товара</label>
            <input type="text" name="product_name" id="product-name"
                value="<?php echo htmlspecialchars($editProduct['name']); ?>" required>
            <label for="product-description">Описание</label>
            <textarea name="product_description" id="product-description"
                required><?php echo htmlspecialchars($editProduct['description']); ?></textarea>
            <label for="product-price">Цена</label>
            <input type="number" name="product_price" id="product-price" min="0" step="0.01"
                value="<?php echo htmlspecialchars($editProduct['price']); ?>" required>
            <label for="product-image">Путь к изображению</label>
            <input type="text" name="product_image" id="product-image"
                value="<?php echo htmlspecialchars($editProduct['image']); ?>" required>
            <label for="product-type">Тип товара</label>
            <select name="product_type" id="product-type" required>
                <option value="sofas" <?php if($editProduct['type'] == 'sofas') echo 'selected'; ?>>Диваны
                </option>
                <option value="cabinets" <?php if($editProduct['type'] == 'cabinets') echo 'selected'; ?>>Шкафы
                </option>
                <option value="tables" <?php if($editProduct['type'] == 'tables') echo 'selected'; ?>>Столы
                </option>
                <option value="beds" <?php if($editProduct['type'] == 'beds') echo 'selected'; ?>>Кровати
                </option>
                <option value="commode" <?php if($editProduct['type'] == 'commode') echo 'selected'; ?>>Комоды
                </option>
                <option value="kitchens" <?php if($editProduct['type'] == 'kitchens') echo 'selected'; ?>>Кухни
                </option>
                <option value="childrens" <?php if($editProduct['type'] == 'childrens') echo 'selected'; ?>>
                    Детская</option>
                <option value="decors" <?php if($editProduct['type'] == 'decors') echo 'selected'; ?>>Декор
                </option>
            </select>
            <button type="submit" class="edit-profile-btn" name="adminUpdateProduct">Сохранить</button>
            <button type="submit" class="delete-profile-btn" name="adminDeleteProduct"
                onclick="return confirm('Удалить этот товар?');" formnovalidate>Удалить товар</button>
            <button type="submit" class="exit-edit-profile-btn" name="exitAdminEditProduct"
                formnovalidate>Выйти</button>
        </form>
    </div>
</div>
<?php } ?>