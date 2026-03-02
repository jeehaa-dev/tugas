<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman logout</title>
<style>
    body { 
        font-family: sans-serif; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        height: 100vh; 
        background-color: #f2f2f2; 
    }
    
    button { 
        width: 100%; 
        padding: 10px; 
        background: #007BFF; 
        color: white; 
        border: none; 
        cursor: pointer;
        
    }

    .logout {
        width: 300px; 
        padding: 20px; 
        background: white; 
        border-radius: 8px; 
        box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        text-align: center;
    }
</style>
</head>
<body>
    <div class="logout">
    <h1>APAKAH ANDA YAKIN INGIN LOGOUT?</h1>
    <button onclick="window.location.href='proses_logout.php'">LOGOUT</button>
    </div>
</body>
</html>