<?php
session_start();
include 'koneksi.php';

if(isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['users'] = $data;
        print '<script>
            alert("Login Berhasil");
            window.location.href = "dashboard.php";</script>';
    } else {
        print '<script>
            alert("Login Gagal");
            window.location.href = "login.php";</script>';
    }

}
?>