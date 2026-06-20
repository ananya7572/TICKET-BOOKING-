<?php
require 'config.php';

// ✅ Add fallback functions for old PHP (below 5.5)
if(!function_exists('password_hash')) {
    function password_hash($password, $algo = null) {
        // ❗ Not secure for production, fine for old WAMP local testing
        return md5($password);
    }
    function password_verify($password, $hash) {
        return md5($password) === $hash;
    }
}

if(isset($_SESSION['user'])){
    header('Location:index.php');
    exit;
}

$error = '';
$flash = '';

// Handle flash messages after registration
if(isset($_SESSION['flash_success'])){
    $flash = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if($email === '' || $password === ''){
        $error = 'Please provide both email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password FROM users WHERE email = ?');
        $stmt->execute(array($email));
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password'])){
            // Successful login
            unset($user['password']);
            $_SESSION['user'] = $user;
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

require 'header.php';
?>

<div class="card">
  <h2>Login</h2>

<?php if($flash): ?>
  <div class="card" style="background:#f0fff0;color:#080;border-left:4px solid #6c6;">
    <?php echo htmlspecialchars($flash); ?>
  </div>
<?php endif; ?>

<?php if($error): ?>
  <div class="card" style="background:#fff0f0;color:#900;border-left:4px solid #f66;">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

  <form method="post" action="login.php" novalidate>
    <div class="form-row">
      <div class="form-group">
        <label>Email</label>
        <input required type="email" name="email" placeholder="you@example.com"/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input required type="password" name="password" placeholder="Password"/>
      </div>
    </div>
    <input type="submit" value="Login"/>
  </form>

  <p style="margin-top:10px;">Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php require 'footer.php'; ?>
