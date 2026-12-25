<?php
if (isset($_POST['noLogBut'])) {
$noLogBut = True;
}
if (isset($_POST['noPasswordBut'])) {
$noPasswordBut = True;
}
if (isset($_POST['prevBut'])) {
$noLogBut = null;
$noPasswordBut = null;
}
if (isset($_POST['regBut'])) {
$login = $_POST['login'];
$password = $_POST['password'];
$rePassword = $_POST['repassword'];
$secret_word = $_POST['secret_word'];
$fio = $_POST['fio'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];

$sqlFindLog = "SELECT * FROM users WHERE login = ?";
$stmtFindLog = $conn->prepare($sqlFindLog);
$stmtFindLog->bind_param('s', $login);
$stmtFindLog->execute();
$resFindLog = $stmtFindLog->get_result();

if(mysqli_num_rows($resFindLog) <= 0) { if($password==$rePassword) { $sqlFindPhone="SELECT * FROM users WHERE phone = ?"
    ; $stmtFindPhone=$conn->prepare($sqlFindPhone);
    $stmtFindPhone->bind_param('s', $phone);
    $stmtFindPhone->execute();
    $resFindPhone = $stmtFindPhone->get_result();
    if(mysqli_num_rows($resFindPhone) <= 0) { $sqlFindEmail="SELECT * FROM users WHERE email = ?" ;
        $stmtFindEmail=$conn->prepare($sqlFindEmail);
        $stmtFindEmail->bind_param('s', $email);
        $stmtFindEmail->execute();
        $resFindEmail = $stmtFindEmail->get_result();
        if(mysqli_num_rows($resFindEmail) <= 0) { $hashPassword=password_hash($password, PASSWORD_DEFAULT);
            $sqlPasteAc="INSERT INTO users (login, password, secret_word, fio, address, phone, email) VALUES (?,?,?,?,?,?,?)"
            ; $stmtPasteAc=$conn->prepare($sqlPasteAc);
            $stmtPasteAc->bind_param('sssssss', $login, $hashPassword, $secret_word, $fio, $address, $phone, $email);
            if($stmtPasteAc->execute()) {
            $noLogBut = True;
            $correctReg = True;
            } else {
            $noLogBut = True;
            $registerError = True;
            }
            } else {
            $noLogBut = True;
            $errorEmail = True;
            }
            } else {
            $noLogBut = True;
            $errorPhone = True;
            }
            } else {
            $noLogBut = True;
            $errorPass = True;
            }
            } else {
            $noLogBut = True;
            $errorLog = True;
            }
            }
            if (isset($_POST['logBut'])) {
            $loginOrPhone = $_POST['loginOrPhone'];
            $hashPassword = $_POST['password'];

            $sqlFindUser = "SELECT * FROM users WHERE login = ? OR phone = ?";
            $stmtFindUser = $conn->prepare($sqlFindUser);
            $stmtFindUser->bind_param('ss', $loginOrPhone, $loginOrPhone);
            $stmtFindUser->execute();
            $resFindUser = $stmtFindUser->get_result();
            $rowFindUser = mysqli_fetch_assoc($resFindUser);
            if(mysqli_num_rows($resFindUser) > 0) {
            if(password_verify($hashPassword, $rowFindUser['password'])) {
            $_SESSION['user_id'] = $rowFindUser['id'];
            $_SESSION['user_login'] = $rowFindUser['login'];
            $_SESSION['user_password'] = $rowFindUser['password'];
            $_SESSION['user_secret_word'] = $rowFindUser['secret_word'];
            $_SESSION['user_fio'] = $rowFindUser['fio'];
            $_SESSION['user_address'] = $rowFindUser['address'];
            $_SESSION['user_phone'] = $rowFindUser['phone'];
            $_SESSION['user_email'] = $rowFindUser['email'];
            $_SESSION['user_role'] = $rowFindUser['role'];
            $correctLog = True;
            } else {
            $errorPassword = True;
            }
            } else {
            $errorLog = True;
            }
            }
            if (isset($_POST['resetPasswordBut'])) {
            $loginOrPhone = $_POST['loginOrPhone'];
            $secret_word = $_POST['secret_word'];
            $newPassword = $_POST['newPassword'];
            $newRePassword = $_POST['newRePassword'];

            $sqlFindUser = "SELECT * FROM users WHERE login = ? OR phone = ?";
            $stmtFindUser = $conn->prepare($sqlFindUser);
            $stmtFindUser->bind_param('ss', $loginOrPhone, $loginOrPhone);
            $stmtFindUser->execute();
            $resFindUser = $stmtFindUser->get_result();
            $rowFindUser = mysqli_fetch_assoc($resFindUser);
            if(mysqli_num_rows($resFindUser) > 0) {
            if ($secret_word == $rowFindUser['secret_word']) {
            if($newPassword == $newRePassword) {
            $hashNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $userId = $rowFindUser['id'];
            $sqlUpdatePassword = "UPDATE users SET password = ? WHERE id = ?";
            $stmtUpdatePassword = $conn->prepare($sqlUpdatePassword);
            $stmtUpdatePassword->bind_param('si', $hashNewPassword, $userId);
            if($stmtUpdatePassword->execute()) {
            $noPasswordBut = True;
            $correctReset = True;
            } else {
            $noPasswordBut = True;
            $errorReset = True;
            }
            } else {
            $noPasswordBut = True;
            $errorRePass = True;
            }
            } else {
            $noPasswordBut = True;
            $errorSecretWord = True;
            }
            } else {
            $noPasswordBut = True;
            $errorLog = True;
            }
            }
            if (isset($_POST['exitAc'])) {
            session_destroy();
            header('Location: profile.php');
            exit;
            }
            if (isset($_POST['editProfileBtn'])) {
            $userId = $_SESSION['user_id'];
            $newLogin = $_POST['login'];
            $newPass = $_POST['password'];
            $newRePass = $_POST['repassword'];
            $newSecretWord = $_POST['secret_word'];
            $newFio = $_POST['fio'];
            $newAddress = $_POST['address'];
            $newPhone = $_POST['phone'];
            $newEmail = $_POST['email'];

            $sqlFindLog = "SELECT * FROM users WHERE login = ? AND id != ?";
            $stmtFindLog = $conn->prepare($sqlFindLog);
            $stmtFindLog->bind_param('si', $newLogin, $userId);
            $stmtFindLog->execute();
            $resFindLog = $stmtFindLog->get_result();

            if(mysqli_num_rows($resFindLog) <= 0) { $sqlFindPhone="SELECT * FROM users WHERE phone = ? AND id != ?" ;
                $stmtFindPhone=$conn->prepare($sqlFindPhone);
                $stmtFindPhone->bind_param('si', $newPhone, $userId);
                $stmtFindPhone->execute();
                $resFindPhone = $stmtFindPhone->get_result();

                if(mysqli_num_rows($resFindPhone) <= 0) {
                    $sqlFindEmail="SELECT * FROM users WHERE email = ? AND id != ?" ; $stmtFindEmail=$conn->
                    prepare($sqlFindEmail);
                    $stmtFindEmail->bind_param('si', $newEmail, $userId);
                    $stmtFindEmail->execute();
                    $resFindEmail = $stmtFindEmail->get_result();

                    if(mysqli_num_rows($resFindEmail) <= 0) { if (!empty($newPass)) { if ($newPass==$newRePass) {
                        $hashPassword=password_hash($newPass, PASSWORD_DEFAULT);
                        $sqlUpdate="UPDATE users SET login = ?, password = ?, secret_word = ?, fio = ?, address = ?, phone = ?, email = ? WHERE id = ?"
                        ; $stmtUpdate=$conn->prepare($sqlUpdate);
                        $stmtUpdate->bind_param('sssssssi', $newLogin, $hashPassword, $newSecretWord, $newFio,
                        $newAddress, $newPhone, $newEmail, $userId);
                        } else {
                        $errorPass = True;
                        }
                        } else {
                        $sqlUpdate = "UPDATE users SET login = ?, secret_word = ?, fio = ?, address = ?, phone = ?,
                        email = ? WHERE id = ?";
                        $stmtUpdate = $conn->prepare($sqlUpdate);
                        $stmtUpdate->bind_param('ssssssi', $newLogin, $newSecretWord, $newFio, $newAddress, $newPhone,
                        $newEmail, $userId);
                        }

                        if (empty($errorPass) && isset($stmtUpdate) && $stmtUpdate->execute()) {
                        $_SESSION['user_login'] = $newLogin;
                        $_SESSION['user_fio'] = $newFio;
                        $_SESSION['user_address'] = $newAddress;
                        $_SESSION['user_phone'] = $newPhone;
                        $_SESSION['user_email'] = $newEmail;
                        $_SESSION['user_secret_word'] = $newSecretWord;

                        $successMessage = True;
                        }
                        } else {
                        $errorEmail = True;
                        }
                        } else {
                        $errorPhone = True;
                        }
                        } else {
                        $errorLog = True;
                        }
                        }
                        if (isset($_POST['adminUpdateUser']) && isset($_SESSION['user_role']) && $_SESSION['user_role']
                        == 'admin') {
                        $editUserId = (int) $_POST['adminEditUserId'];
                        $login = $_POST['login'];
                        $password = $_POST['password'];
                        $secret_word = $_POST['secret_word'];
                        $fio = $_POST['fio'];
                        $address = $_POST['address'];
                        $phone = $_POST['phone'];
                        $email = $_POST['email'];
                        $role = $_POST['role'] == 'admin' ? 'admin' : 'user';

                        if (!empty($password) && $password == $_POST['repassword']) {
                        $password = password_hash($password, PASSWORD_DEFAULT);
                        $sqlUpdateUser = "UPDATE users SET login = ?, password = ?, secret_word = ?, fio = ?, address =
                        ?, phone = ?, email = ?, role = ? WHERE id = ?";
                        $stmtUpdateUser = $conn->prepare($sqlUpdateUser);
                        $stmtUpdateUser->bind_param('ssssssssi', $login, $password, $secret_word, $fio, $address,
                        $phone, $email, $role, $editUserId);
                        } elseif (empty($password)) {
                        $sqlUpdateUser = "UPDATE users SET login = ?, secret_word = ?, fio = ?, address = ?, phone = ?,
                        email = ?, role = ? WHERE id = ?";
                        $stmtUpdateUser = $conn->prepare($sqlUpdateUser);
                        $stmtUpdateUser->bind_param('sssssssi', $login, $secret_word, $fio, $address, $phone, $email,
                        $role, $editUserId);
                        }

                        if (isset($stmtUpdateUser) && $stmtUpdateUser->execute()) {
                        $adminEditSuccess = true;
                        } else {
                        $adminEditError = true;
                        }
                        $adminEditUserId = $editUserId;
                        }
                        if (isset($_POST['adminDeleteProduct']) && isset($_SESSION['user_role']) &&
                        $_SESSION['user_role'] == 'admin') {
                        $deleteProductId = (int) $_POST['adminEditProductId'];
                        $stmtDeleteProduct = $conn->prepare("DELETE FROM products WHERE id = ?");
                        $stmtDeleteProduct->bind_param('i', $deleteProductId);
                        if ($stmtDeleteProduct->execute()) {
                        header('Location: profile.php');
                        exit;
                        }
                        $adminProductDeleteError = true;
                        $editProductId = $deleteProductId;
                        }
                        if (isset($_POST['adminDeleteUser']) && isset($_SESSION['user_role']) && $_SESSION['user_role']
                        == 'admin') {
                        $deleteUserId = (int) $_POST['adminEditUserId'];
                        if ($deleteUserId != (int) $_SESSION['user_id']) {
                        $stmtDeleteUser = $conn->prepare("DELETE FROM users WHERE id = ?");
                        $stmtDeleteUser->bind_param('i', $deleteUserId);
                        if ($stmtDeleteUser->execute()) {
                        header('Location: profile.php');
                        exit;
                        }
                        }
                        $adminUserDeleteError = true;
                        $editUserId = $deleteUserId;
                        $adminEditUserId = $deleteUserId;
                        }
                        if (isset($_POST['adminAddProduct']) && isset($_SESSION['user_role']) && $_SESSION['user_role']
                        == 'admin') {
                        $productName = $_POST['product_name'];
                        $productDescription = $_POST['product_description'];
                        $productPrice = (int) $_POST['product_price'];
                        $productImage = $_POST['product_image'];
                        $productType = $_POST['product_type'];
                        $stmtAddProduct = $conn->prepare("INSERT INTO products (name, description, price, image, type)
                        VALUES (?, ?, ?, ?, ?)");
                        $stmtAddProduct->bind_param('ssiss', $productName, $productDescription, $productPrice,
                        $productImage, $productType);
                        $adminAddProductSuccess = $stmtAddProduct->execute();
                        $showAddProductModal = true;
                        }
                        if (isset($_POST['adminAddUser']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] ==
                        'admin') {
                        $login = $_POST['login'];
                        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                        $secretWord = $_POST['secret_word'];
                        $fio = $_POST['fio'];
                        $address = $_POST['address'];
                        $phone = $_POST['phone'];
                        $email = $_POST['email'];
                        $role = $_POST['role'] == 'admin' ? 'admin' : 'user';
                        $stmtAddUser = $conn->prepare("INSERT INTO users (login, password, secret_word, fio, address,
                        phone, email, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmtAddUser->bind_param('ssssssss', $login, $password, $secretWord, $fio, $address, $phone,
                        $email, $role);
                        $adminAddUserSuccess = $stmtAddUser->execute();
                        $showAddUserModal = true;
                        }
                        if (isset($_POST['adminUpdateProduct']) && isset($_SESSION['user_role']) &&
                        $_SESSION['user_role'] == 'admin') {
                        $editProductId = (int) $_POST['adminEditProductId'];
                        $productName = $_POST['product_name'];
                        $productDescription = $_POST['product_description'];
                        $productPrice = (float) $_POST['product_price'];
                        $productImage = $_POST['product_image'];
                        $productType = $_POST['product_type'];

                        $sqlUpdateProduct = "UPDATE products SET name = ?, description = ?, price = ?, image = ?, type =
                        ? WHERE id = ?";
                        $stmtUpdateProduct = $conn->prepare($sqlUpdateProduct);
                        $stmtUpdateProduct->bind_param('ssdssi', $productName, $productDescription, $productPrice,
                        $productImage, $productType, $editProductId);

                        if ($stmtUpdateProduct->execute()) {
                        $adminProductSuccess = true;
                        } else {
                        $adminProductError = true;
                        }
                        }
                        if (isset($_POST['exitAdminEditProduct'])) {
                        $productSearch = isset($_POST['search_input']) ? urlencode($_POST['search_input']) : '';
                        header('Location: profile.php?search_input=' . $productSearch);
                        exit;
                        }
                        if (isset($_POST['exitAdminEditUser'])) {
                        $userSearch = isset($_POST['user_search']) ? urlencode($_POST['user_search']) : '';
                        header('Location: profile.php?user_search=' . $userSearch);
                        exit;
                        }
                        if (isset($_POST['deleteSupportRequest']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
                        $requestId = (int) $_POST['request_id'];
                        $stmtDeleteRequest = $conn->prepare("DELETE FROM support_requests WHERE id = ?");
                        $stmtDeleteRequest->bind_param('i', $requestId);
                        $stmtDeleteRequest->execute();
                        header('Location: profile.php');
                        exit;
                        }
                        if (isset($_POST['exitEditProfileModal'])) {
                        header('Location: profile.php');
                        exit;
                        }
?>