<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman login</title>
<style>
    body { 
        font-family: sans-serif; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        height: 100vh; 
        background-color: #f2f2f2; 
    }

    .login {
        width: 300px; 
        padding: 20px; 
        background: white; 
        border-radius: 8px; 
        box-shadow: 0 0 10px rgba(0,0,0,0.1); 
    }

    button { 
        width: 100%; 
        padding: 10px; 
        background: #007BFF; 
        color: white; 
        border: none; 
        cursor: pointer;
        
    }

    input { 
        width: 100%; 
        padding: 10px; 
        margin: 10px 0; 
        box-sizing: border-box; 
    }

</style>
</head>
<body>
    <div class="login">
        <form action="proses_login.php" method="post">
            <h1 align="center">LOGIN</h1>
            <label >Username</label>
            <input type="text" name="username" required>
        
            <label>Password</label>
            <input type="password" name="password" required>
        
            <button type="submit">Masuk</button>
            <a href="lupapw.php">lupa password?</a>
        </form>
    </div>
</body>
</html>