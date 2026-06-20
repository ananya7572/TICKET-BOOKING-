<?php
require 'config.php';
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $u = $_POST['username'];
    $p = $_POST['password'];
    if($u === 'Indianrailway2026' && $p === 'Ir@143'){
        $_SESSION['admin'] = array('username' => $u); // use array() instead of []
        header('Location: admin_panel.php'); 
        exit;
    } else {
        $error = 'Invalid admin credentials.';
    }
}

require 'header.php';
?>

<div class="card">
  <h2>Admin Login</h2>
  <?php if($error) echo "<div class='small' style='color:#e74c3c'>$error</div>"; ?>
  <form method="post">
    <div class="form-row">
      <div class="form-group">
        <label>Username</label>
        <input name="username" required/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required/>
      </div>
    </div>
    <input type="submit" value="Login as Admin"/>
  </form>
</div>

<?php require 'footer.php'; ?>
