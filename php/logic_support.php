<?php
if (isset($_POST['supBut'])) {
    $fio = $_POST['fio'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sqlPasteMessage = "INSERT INTO support_requests (fio, address, phone, email, message) VALUES (?,?,?,?,?)";
    $stmtPasteMessage = $conn->prepare($sqlPasteMessage);
    $stmtPasteMessage->bind_param('sssss', $fio, $address, $phone, $email, $message);
    if ($stmtPasteMessage->execute()){
        $correctMessage = True;
        header('Location: support.php?success=1#form-section');
        exit;
    } else {
        $errorMessage = True;
    }
}
?>