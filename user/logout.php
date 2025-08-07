<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logged Out - MaidConnect</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <meta http-equiv="refresh" content="2;url=../index.php">
</head>
<body>
  <div class="container">
    <h2>You have been logged out.</h2>
    <p>Redirecting to homepage...</p>
  </div>
</body>
</html>
