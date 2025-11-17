<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>Menu Utama Admin</h1>
        <p>Selamat datang di website Ricky Jordan! Gunakan menu di samping untuk mengakses fitur-fitur aplikasi.</p>
    </div>
</body>
</html>
