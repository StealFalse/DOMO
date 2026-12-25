<?php include 'php/connect.php'; ?>
<?php include 'php/logic_profile.php'; ?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domo</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">
    <link rel="icon" href="image/logo.png" type="image/png">
</head>

<body>
    <?php include 'php/header.php'; ?>
    <main>
        <?php include 'php/modal_profile_add_product.php'; ?>
        <?php include 'php/modal_profile_add_user.php'; ?>
        <?php include 'php/modal_profile_edit_product.php'; ?>

        <?php include 'php/modal_profile_edit_user.php'; ?>
        <?php include 'php/modal_profile_edit_auth.php'; ?>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
        <?php include 'php/block_profile_admin_account.php'; ?>
        <?php } else { ?>
        <?php include 'php/block_profile_account.php'; ?>
        <?php } ?>
    </main>
    <?php include 'php/footer.php'; ?>
    <script src="script.js"></script>
</body>

</html>