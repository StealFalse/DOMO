<?php
if (isset($_POST['formBut'])) {
    $_SESSION['receipt'] = $_POST['receipt'];
    $_SESSION['assembly'] = $_POST['assembly'];
    header('Location: basket.php');
    exit;
}
if (isset($_POST['formSendBut'])) {
    $user_id = $_SESSION['user_id'];
    
    $sqlSum = "SELECT SUM(products.price * basket.quantity) as total 
               FROM basket 
               JOIN products ON basket.product_id = products.id 
               WHERE basket.user_id = ?";
    $stmtSum = $conn->prepare($sqlSum);
    $stmtSum->bind_param('i', $user_id);
    $stmtSum->execute();
    $resSum = $stmtSum->get_result()->fetch_assoc();
    $totalPrice = $resSum['total'] ?? 0;
    
    $deliveryPrice = (isset($_SESSION['receipt']) && $_SESSION['receipt'] == 'delivery') ? 4000 : 0;
    $assemblyPrice = (isset($_SESSION['assembly']) && $_SESSION['assembly'] == 'yes') ? 2500 : 0;
    $price = $totalPrice + $deliveryPrice + $assemblyPrice;
    
    $delivery = isset($_SESSION['receipt']) ? $_SESSION['receipt'] : 'self_pickup';
    $assembly = isset($_SESSION['assembly']) ? $_SESSION['assembly'] : 'no';
    
    $status = ($delivery == 'delivery') ? 'Доставлен' : 'Можно забирать';

    $sqlPasteOrder = "INSERT INTO orders (user_id, total_price, delivery_type, assembly, status) VALUES (?,?,?,?,?)";
    $stmtPasteOrder = $conn->prepare($sqlPasteOrder);
    $stmtPasteOrder->bind_param('iisss', $user_id, $price, $delivery, $assembly, $status);
    
    if($stmtPasteOrder->execute()) {
        $order_id = $conn->insert_id;

        $sqlItems = "SELECT basket.product_id, basket.quantity, products.price 
                     FROM basket 
                     JOIN products ON basket.product_id = products.id 
                     WHERE basket.user_id = ?";
        $stmtItems = $conn->prepare($sqlItems);
        $stmtItems->bind_param('i', $user_id);
        $stmtItems->execute();
        $resItems = $stmtItems->get_result();

        $sqlInsertItem = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmtInsertItem = $conn->prepare($sqlInsertItem);

        while ($item = $resItems->fetch_assoc()) {
            $stmtInsertItem->bind_param('iiii', $order_id, $item['product_id'], $item['quantity'], $item['price']);
            $stmtInsertItem->execute();
        }

        $sqlClear = "DELETE FROM basket WHERE user_id = ?";
        $stmtClear = $conn->prepare($sqlClear);
        $stmtClear->bind_param('i', $user_id);
        $stmtClear->execute();

        unset($_SESSION['receipt']);
        unset($_SESSION['assembly']);

        echo ' <div class="modal-success-order">
                <div class="modal-success-order-inf">
                    <i class="fas fa-check"></i>
                    <p class="modal-success-order-text-one">Заказ успешно оформлен</p>
                    <p class="modal-success-order-text-two">Подробности заказа можете посмотреть в своем личном кабинете</p>
                    <a href="basket.php">Закрыть</a>
                </div>
            </div>';
    } else {
        echo '<div class="modal-success-order">
        <div class="modal-success-order-inf-error">
            <i class="fas fa-xmark"></i>
            <p class="modal-success-order-text-one">Ошибка</p>
            <p class="modal-success-order-text-two">Повторите позже</p>
            <a href="basket.php">Закрыть</a>
        </div>
    </div>';
    }
}
?>