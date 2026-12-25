<?php include 'php/connect.php'; ?>
<?php include 'php/logic_basket.php'; ?>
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
        <?php if(!empty($_SESSION['user_id'])) { ?>
        <div class="block-basket">
            <div class="block-basket-products">
                <?php
                    $user_id = $_SESSION['user_id'];
                    $sqlBasket = "SELECT basket.id as basket_id, basket.quantity, products.name, products.price, products.image, products.description
                                  FROM basket
                                  JOIN products ON basket.product_id = products.id
                                  WHERE basket.user_id = ?";
                    $stmtBasket = $conn->prepare($sqlBasket);
                    $stmtBasket->bind_param('i', $user_id);
                    $stmtBasket->execute();
                    $resBasket = $stmtBasket->get_result();

                    $totalPrice = 0;
                    $totalCount = 0;

                    if(mysqli_num_rows($resBasket) > 0) {
                        while($item = mysqli_fetch_assoc($resBasket)) {
                            $itemTotal = $item['price'] * $item['quantity'];
                            $totalPrice += $itemTotal;
                            $totalCount += $item['quantity'];
                ?>
                <div class="block-basket-products-card">
                    <img src="<?php echo $item['image']; ?>">
                    <div class="block-basket-products-card-top">
                        <div class="block-basket-products-card-problem-one">
                            <div class="block-basket-products-card-bot">
                                <p class="product-card-text-one"><?php echo $item['name']; ?></p>
                                <p class="product-card-text-two">
                                    <?php echo number_format($item['price'], 0, '', ' '); ?> ₽
                                </p>
                            </div>
                            <div class="block-basket-products-card-bot">
                                <p class="product-card-text-free"><?php echo $item['description']; ?></p>
                            </div>
                        </div>

                        <div class="basket-quantity-control">
                            <p class="product-card-text-four">Количество: <?php echo $item['quantity']; ?></p>
                            <div class="basket-buttons">
                                <form method="POST" action="php/basket_action.php" style="display:inline;">
                                    <input type="hidden" name="basket_id" value="<?php echo $item['basket_id']; ?>">
                                    <input type="hidden" name="action" value="minus">
                                    <button type="submit" class="basket-btn-control"
                                        onclick="if(<?php echo $item['quantity']; ?> === 1) return confirm('Вы уверены, что хотите удалить этот товар из корзины?');">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </form>
                                <form method="POST" action="php/basket_action.php" style="display:inline;">
                                    <input type="hidden" name="basket_id" value="<?php echo $item['basket_id']; ?>">
                                    <input type="hidden" name="action" value="plus">
                                    <button type="submit" class="basket-btn-control">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    } else {
                        echo '<p class="no-basket-text">Ваша корзина пуста</p>';
                    }
                ?>
            </div>
            <div class="block-basket-formalization">
                <p class="block-basket-formalization-text-one">Ваша корзина</p>
                <div class="block-basket-formalization-micro">
                    <p class="block-basket-formalization-text-two">Товары: <?php echo $totalCount; ?></p>
                    <p class="block-basket-formalization-text-two"><?php echo number_format($totalPrice, 0, '', ' '); ?>
                        ₽</p>
                </div>
                <form action="basket.php" method="POST">
                    <div class="block-basket-formalization-micro">
                        <p class="block-basket-formalization-text-two">Как будете забирать</p>
                        <select name="receipt" id="receipt">
                            <option value="delivery"
                                <?php if(isset($_SESSION['receipt']) && $_SESSION['receipt'] == 'delivery') echo 'selected'; ?>>
                                Доставка (4000 ₽)</option>
                            <option value="self_pickup"
                                <?php if(isset($_SESSION['receipt']) && $_SESSION['receipt'] == 'self_pickup') echo 'selected'; ?>>
                                Самовывоз (0 ₽)</option>
                        </select>
                    </div>
                    <div class="block-basket-formalization-micro">
                        <p class="block-basket-formalization-text-two">Сборка</p>
                        <select name="assembly" id="assembly">
                            <option value="no"
                                <?php if(isset($_SESSION['assembly']) && $_SESSION['assembly'] == 'no') echo 'selected'; ?>>
                                Нет</option>
                            <option value="yes"
                                <?php if(isset($_SESSION['assembly']) && $_SESSION['assembly'] == 'yes') echo 'selected'; ?>>
                                Да (2500 ₽)</option>
                        </select>
                    </div>
                    <hr>

                    <?php 
                    $deliveryPrice = (isset($_SESSION['receipt']) && $_SESSION['receipt'] == 'delivery') ? 4000 : 0;
                    $assemblyPrice = (isset($_SESSION['assembly']) && $_SESSION['assembly'] == 'yes') ? 2500 : 0;
                    $finalPrice = $totalPrice + $deliveryPrice + $assemblyPrice;
                    ?>

                    <div class="block-basket-formalization-micro">
                        <p class="block-basket-formalization-text-one">Итого</p>
                        <p class="block-basket-formalization-text-three">
                            <?php echo number_format($finalPrice, 0, '', ' '); ?> ₽</p>
                    </div>
                    <div class="block-basket-formalization-micro">
                        <p class="block-basket-formalization-text-two">Товары: <?php echo $totalCount; ?></p>
                        <p class="block-basket-formalization-text-two">
                            <?php echo number_format($totalPrice, 0, '', ' '); ?> ₽</p>
                    </div>
                    <div class="block-basket-formalization-micro">
                        <p class="block-basket-formalization-text-two">Доставка</p>
                        <p class="block-basket-formalization-text-two">
                            <?php echo $deliveryPrice > 0 ? number_format($deliveryPrice, 0, '', ' ') . ' ₽' : '-'; ?>
                        </p>
                    </div>
                    <div class="block-basket-formalization-micro">
                        <p class="block-basket-formalization-text-two">Сборка</p>
                        <p class="block-basket-formalization-text-two">
                            <?php echo $assemblyPrice > 0 ? number_format($assemblyPrice, 0, '', ' ') . ' ₽' : '-'; ?>
                        </p>
                    </div>
                    <button type="submit" name="formBut" id="formBut">Применить</button>
                    <button type="submit" class="basket-button-send" name="formSendBut"
                        id="formSendBut">Заказать</button>
                    <p class="block-basket-formalization-text-four">Нажмите «Применить», чтобы пересчитать итоговую
                        стоимость с учетом доставки и сборки.</p>
                </form>
            </div>
        </div>
        <?php } else { ?>
        <p class="title-text-profile-top no-auth">Вы не авторизованы</p>
        <p class="title-text-profile-bot">Войдите в аккаунт, прежде чем заказать товары</p>
        <a href="profile.php" class="button-no-auth">Войти в аккаунт</a>
        <?php } ?>
    </main>
    <?php include 'php/footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>