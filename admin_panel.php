<?php
require 'config.php';
if(!isset($_SESSION['admin'])){
    header('Location: admin_login.php');
    exit;
}
require 'header.php';
?>

<div class="card">
  <h2>Admin Panel</h2>
  <p>Welcome, <?=htmlspecialchars($_SESSION['admin']['username'])?>!</p>
  <ul>
    <li><a href="add_train.php">Add Train</a></li>
    <li><a href="logout.php">Logout Admin</a></li>
  </ul>
</div>

<?php require 'footer.php'; ?>
