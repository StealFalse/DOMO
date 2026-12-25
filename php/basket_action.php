<?php
include 'connect.php';

if (!empty($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $basket_id = (int)$_POST['basket_id'];
    $action = $_POST['action'];

    if ($action === 'plus') {
        $sql = "UPDATE basket SET quantity = quantity + 1 WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $basket_id, $_SESSION['user_id']);
        $stmt->execute();
    } elseif ($action === 'minus') {
        $sqlCheck = "SELECT quantity FROM basket WHERE id = ? AND user_id = ?";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bind_param('ii', $basket_id, $_SESSION['user_id']);
        $stmtCheck->execute();
        $resCheck = $stmtCheck->get_result();
        
        if ($row = $resCheck->fetch_assoc()) {
            if ($row['quantity'] > 1) {
                $sql = "UPDATE basket SET quantity = quantity - 1 WHERE id = ? AND user_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ii', $basket_id, $_SESSION['user_id']);
                $stmt->execute();
            } else {
                $sql = "DELETE FROM basket WHERE id = ? AND user_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ii', $basket_id, $_SESSION['user_id']);
                $stmt->execute();
            }
        }
    }
}

header('Location: ../basket.php');
exit;