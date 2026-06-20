<?php
if (session_id() == '') {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Train Ticket Booking</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="index.php">Train Ticket Booking</a></h1>
    <nav>
      <?php if(isset($_SESSION['user'])) { ?>
        <a href="mybookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
      <?php } else { ?>
        <a href="login.php" class="blue-btn">User Login</a>
        <a href="admin_login.php" class="blue-btn">Admin Login</a>
      <?php } ?>
    </nav>
  </div>
</header>
<main class="container">
