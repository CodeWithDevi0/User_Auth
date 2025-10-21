<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
</head>
<body>
    <h1>Welcome <?= $_SESSION['username']; ?></h1>
    <p>This is the admin page</p>
    <button class="btn btn-primary" onclick="window.location.href='./database/logout.php'">Logout</button>
    
</body>
</html>