<?php 
include 'connect.php';

if(empty($_SESSION['user_id'])) {
    header('Location: ../profile.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = (int)$_GET['id'];

$sqlCheck = "SELECT * FROM basket WHERE user_id = ? AND product_id = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param('ii', $user_id, $product_id);
$stmtCheck->execute();
$resCheck = $stmtCheck->get_result();

if(mysqli_num_rows($resCheck) > 0) {
    $sqlUpdate = "UPDATE basket SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param('ii', $user_id, $product_id);
    $stmtUpdate->execute();
} else {
    $sqlInsert = "INSERT INTO basket (user_id, product_id, quantity) VALUES (?, ?, 1)";
    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bind_param('ii', $user_id, $product_id);
    $stmtInsert->execute();
}

header('Location: ../catalog.php');
exit;
?>