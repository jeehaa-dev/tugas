<?php
session_start();
if (!isset($_SESSION['users'])) {
    header("location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman dashboard</title>
</head>
<body>
    <div class="logout" style="text-align: center;">
        <h1>SELAMAT DATANG DI HALAMAN DASHBOARD</h1>
        <a href="logout.php">LOGOUT</a>
        <h3>Anjay udah masuk nie bosquee</h3>
    </div>
</body>
</html>