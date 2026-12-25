        <h2 class="title-text-profile-top">Товары</h2>
        <p class="title-text-profile-bot">Введите название товара, чтобы изменить или удалить его</p>
        <form class="search-admin" action="profile.php" method="GET">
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
        <?php
            $filterApplied = false;
            $sql = "SELECT * FROM products";

            if(isset($_GET['search_input']) && !empty($_GET['search_input'])) {
                $search_input = $_GET['search_input'];
                $sql .= " WHERE name LIKE '%$search_input%'";
                $filterApplied = true;
            }
            if(isset($_GET['min_price']) && !empty($_GET['min_price'])) {
                $min_price = $_GET['min_price'];
                $sql .= $filterApplied ? " AND price >= $min_price" : " WHERE price >= $min_price";
                $filterApplied = true;
            }
            if(isset($_GET['max_price']) && !empty($_GET['max_price'])) {
                $max_price = $_GET['max_price'];
                $sql .= $filterApplied ? " AND price <= $max_price" : " WHERE price <= $max_price";
                $filterApplied = true;
            }
            if(isset($_GET['search_type']) && !empty($_GET['search_type'])) {
                $search_type = $_GET['search_type'];
                $sql .= $filterApplied ? " AND type = '$search_type'" : " WHERE type = '$search_type'";
                $filterApplied = true;
            }

            if($filterApplied) {
                $result = mysqli_query($conn, $sql);
        ?>
        <div class="grid-catalog">
            <?php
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
                    <form method="POST">
                        <input type="hidden" name="adminEditProductId" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="search_input"
                            value="<?php echo htmlspecialchars($_GET['search_input'] ?? ''); ?>">
                        <button type="submit" class="user-edit-button" name="adminEditProduct">Редактировать</button>
                    </form>
                </div>
            </div>
            <?php
                }
            } else {
                echo '<h2 class="title-text-h2 catalog-title-text-none">Таких товаров нет :(</h2>';
            }
            ?>
        </div>
        <?php } ?>
        <h2 class="title-text-profile-top">Пользователи</h2>
        <p class="title-text-profile-bot">Введите логин или номер телефона пользователя, чтобы изменить или удалить его
        </p>
        <form action="profile.php" method="GET">
            <div class="search-block">
                <input class="search-input" type="text" placeholder="Введите логин или номер телефона"
                    name="user_search"
                    value="<?php echo isset($_GET['user_search']) ? htmlspecialchars($_GET['user_search']) : ''; ?>">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div class="filter-block-right filter-block-right-admin">
                <button type="submit" class="filter-button filter-button-admin">Применить</button>
            </div>
        </form>
        <?php
            if(isset($_GET['user_search']) && !empty($_GET['user_search'])) {
                $user_search = mysqli_real_escape_string($conn, $_GET['user_search']);
                $sqlUsers = "SELECT * FROM users WHERE login LIKE '%$user_search%' OR phone LIKE '%$user_search%'";
                $resultUsers = mysqli_query($conn, $sqlUsers);
        ?>
        <div class="grid-catalog">
            <?php
            if (mysqli_num_rows($resultUsers) > 0) {
                while($user = mysqli_fetch_assoc($resultUsers)) {
            ?>
            <div class="grid-catalog-card">
                <div class="grid-catalog-card-top">
                    <img src="image/avatar.png" alt="Аватар пользователя">
                    <p class="grid-catalog-card-text-one"><?php echo $user['login']; ?></p>
                    <p class="grid-catalog-card-text-two"><?php echo $user['fio']; ?></p>
                    <p class="grid-catalog-card-text-two"><?php echo $user['phone']; ?></p>
                </div>
                <div class="grid-catalog-card-bot">
                    <form method="POST">
                        <input type="hidden" name="adminEditUserId" value="<?php echo $user['id']; ?>">
                        <input type="hidden" name="user_search"
                            value="<?php echo htmlspecialchars($_GET['user_search']); ?>">
                        <button type="submit" class="user-edit-button" name="adminEditUser">Редактировать</button>
                    </form>
                </div>
            </div>
            <?php
                }
            } else {
                echo '<h2 class="title-text-h2 catalog-title-text-none">Пользователи не найдены</h2>';
            }
            ?>
        </div>
        <?php } ?>
        <h2 class="title-text-profile-top">Заявки пользователей</h2>
        <p class="title-text-profile-bot">Заявки, отправленные через форму обратной связи</p>
        <div class="admin-support-requests">
            <?php
                $sqlRequests = "SELECT * FROM support_requests ORDER BY created_at DESC";
                $resultRequests = mysqli_query($conn, $sqlRequests);
                if ($resultRequests && mysqli_num_rows($resultRequests) > 0) {
                    while ($request = mysqli_fetch_assoc($resultRequests)) {
            ?>
            <div class="block-faq-card admin-support-request">
                <p class="block-faq-card-text-one"><?php echo htmlspecialchars($request['fio'], ENT_QUOTES); ?>
                </p>
                <p class="support-request-contact">
                    Телефон: <?php echo htmlspecialchars($request['phone'], ENT_QUOTES); ?>
                </p>
                <p class="support-request-contact"> Email: <a
                        href="mailto:<?php echo htmlspecialchars($request['email'], ENT_QUOTES); ?>"><?php echo htmlspecialchars($request['email'], ENT_QUOTES); ?></a>
                </p>
                <p class="support-request-contact">Адрес:
                    <?php echo htmlspecialchars($request['address'], ENT_QUOTES); ?></p>
                <p class="block-faq-card-text-two">
                    <?php echo nl2br(htmlspecialchars($request['message'], ENT_QUOTES)); ?></p>
                <p class="support-request-date">Получено:
                    <?php echo htmlspecialchars($request['created_at'], ENT_QUOTES); ?></p>
                <form method="POST" class="support-request-delete-form">
                    <input type="hidden" name="request_id" value="<?php echo (int) $request['id']; ?>">
                    <button type="submit" name="deleteSupportRequest" class="delete-profile-btn"
                        onclick="return confirm('Удалить эту заявку?');">Удалить заявку</button>
                </form>
            </div>
            <?php
                    }
                } else {
                    echo '<p class="block-faq-card-text-two admin-support-empty">Заявок пока нет</p>';
                }
            ?>
        </div>