            <div class="block-profile-auth-right">
                <?php
                $userId = $_SESSION['user_id'];
                $sqlOrders = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
                $stmtOrders = $conn->prepare($sqlOrders);
                $stmtOrders->bind_param('i', $userId);
                $stmtOrders->execute();
                $resOrders = $stmtOrders->get_result();

                if (mysqli_num_rows($resOrders) > 0) {
                    $orderNumber = 1;
                    while ($order = mysqli_fetch_assoc($resOrders)) {
                ?>
                <div class="order-block">
                    <div class="order-card-header">
                        <div class="order-card-title">
                            <h3>Заказ №<?php echo $orderNumber; ?></h3>
                            <span
                                class="order-total-price"><?php echo number_format($order['total_price'], 0, '', ' '); ?>
                                ₽</span>
                        </div>
                        <div class="order-card-status">
                            <span class="order-status"><?php echo $order['status']; ?></span>
                            <p class="order-assembly-info">Сборка:
                                <?php echo ($order['assembly'] == 'yes') ? 'Да' : 'Нет'; ?></p>
                        </div>
                    </div>

                    <div class="order-card-body">
                        <?php
                        $sqlItems = "SELECT order_items.quantity, products.name, products.description, products.image, products.price 
                                     FROM order_items 
                                     JOIN products ON order_items.product_id = products.id 
                                     WHERE order_items.order_id = ?";
                        $stmtItems = $conn->prepare($sqlItems);
                        $stmtItems->bind_param('i', $order['id']);
                        $stmtItems->execute();
                        $resItems = $stmtItems->get_result();

                        while ($item = mysqli_fetch_assoc($resItems)) {
                        ?>
                        <div class="order-item">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            <div class="order-item-info">
                                <div class="order-item-top">
                                    <h4><?php echo $item['name']; ?></h4>
                                    <span
                                        class="order-item-price"><?php echo number_format($item['price'], 0, '', ' '); ?>
                                        ₽</span>
                                </div>
                                <p class="order-item-desc"><?php echo $item['description']; ?></p>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <?php
                        $orderNumber++;
                    }
                } else {
                    echo '<p style="text-align:center; font-size: 20px; color: #888;">У вас пока нет заказов</p>';
                }
                ?>
            </div>