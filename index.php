<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>MaidConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to MaidConnect</h1>
        <nav class="navbar">
            <a href="search.php">Search Maids</a>
            <a href="user/register.php">Register</a>
            <a href="user/login.php">Login</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="maids/add-maid.php">Add Maid</a>
                <a href="user/logout.php">Logout</a>
            <?php endif; ?>
        </nav>
    </div>
</body>
</html>
