<?php include 'php/connect.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domo - каталог</title>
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
        <form action="catalog.php" method="GET">
            <div class="search-block">
                <input class="search-input" type="text" placeholder="Введите название товара" id="search_input"
                    name="search_input"
                    value="<?php echo isset($_GET['search_input']) ? htmlspecialchars($_GET['search_input']) : ''; ?>">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div class="filter-block">
                <div class="filter-block-left">
                    <div class="filter-price">
                        <p>Цена</p>
                        <input type="number" placeholder="От 1₽" id="min_price" name="min_price"
                            value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>">
                        <input type="number" placeholder="До 900 000₽" id="max_price" name="max_price"
                            value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">
                    </div>
                    <div class="filter-type">
                        <p>Тип</p>
                        <select name="search_type" id="search_type">
                            <option value="">Ничего</option>
                            <option value="sofas"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'sofas') echo 'selected'; ?>>
                                Диваны</option>
                            <option value="cabinets"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'cabinets') echo 'selected'; ?>>
                                Шкафы</option>
                            <option value="tables"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'tables') echo 'selected'; ?>>
                                Столы</option>
                            <option value="beds"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'beds') echo 'selected'; ?>>
                                Кровати</option>
                            <option value="commode"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'commode') echo 'selected'; ?>>
                                Комоды</option>
                            <option value="kitchens"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'kitchens') echo 'selected'; ?>>
                                Кухня</option>
                            <option value="childrens"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'childrens') echo 'selected'; ?>>
                                Детская</option>
                            <option value="decors"
                                <?php if(isset($_GET['search_type']) && $_GET['search_type'] == 'decors') echo 'selected'; ?>>
                                Декор</option>
                        </select>
                    </div>
                </div>
                <div class="filter-block-right">
                    <button type="submit" class="filter-button">Применить</button>
                </div>
            </div>
        </form>
        <div class="grid-catalog">
            <?php
            $sql = "SELECT * FROM products WHERE 1=1";

            if(isset($_GET['search_input']) && !empty($_GET['search_input'])) {
                $search_input = $_GET['search_input'];
                $sql .= " AND name LIKE '%$search_input%'";
            }
            if(isset($_GET['min_price']) && !empty($_GET['min_price'])) {
                $min_price = $_GET['min_price'];
                $sql .= " AND price >= $min_price";
            }
            if(isset($_GET['max_price']) && !empty($_GET['max_price'])) {
                $max_price = $_GET['max_price'];
                $sql .= " AND price <= $max_price";
            }
            if(isset($_GET['search_type']) && !empty($_GET['search_type'])) {
                $search_type = $_GET['search_type'];
                $sql .= " AND type = '$search_type'";
            }
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="grid-catalog-card">
                <div class="grid-catalog-card-top">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <p class="grid-catalog-card-text-one"><?php echo $row['name']; ?></p>
                    <p class="grid-catalog-card-text-two"><?php echo $row['description']; ?></p>
                </div>
                <div class="grid-catalog-card-bot">
                    <a href="<?php echo empty($_SESSION['user_id']) ? 'profile.php' : 'php/add_to_basket.php?id=' . $row['id']; ?>"
                        <?php if (!empty($_SESSION['user_id'])) echo "onclick=\"alert('Товар добавлен в корзину!');\""; ?>>
                        <?php echo number_format($row['price'], 0, '', ' '); ?> ₽
                        <i class="fas fa-basket-shopping"></i>
                    </a>
                </div>
            </div>
            <?php
                }
            } else {
                echo '</div><div class="grid-catalog" style="justify-content: center; margin-top: 0;">';
                echo '<h2 class="title-text-h2 catalog-title-text-none">Таких товаров нет :(</h2>';
            }
            ?>
        </div>
    </main>
    <?php include 'php/footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>