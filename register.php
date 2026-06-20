<?php
require 'config.php';

// ✅ Add this fallback for older PHP versions (below 5.5)
if(!function_exists('password_hash')) {
    function password_hash($password, $algo = null) {
        // ❗ Temporary: for old PHP (MD5 is not secure, but works locally)
        return md5($password);
    }
    function password_verify($password, $hash) {
        return md5($password) === $hash;
    }
}

// Redirect logged-in users
if (isset($_SESSION['user'])) {
    header('Location:index.php');
    exit;
}

$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $cpassword = isset($_POST['cpassword']) ? $_POST['cpassword'] : '';

    // Basic validation
    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($phone === '') $errors[] = 'Phone number is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $cpassword) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check if email already exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute(array($email));

        if ($stmt->fetch()) {
            $errors[] = 'Email is already registered. Please login or use another email.';
        } else {
            // Insert user with hashed password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
            $stmt->execute(array($name, $email, $phone, $hash));

            // Redirect to login with success message
            $_SESSION['flash_success'] = 'Registration successful. You can now login.';
            header('Location: login.php');
            exit;
        }
    }
}

require 'header.php';
?>

<div class="card">
  <h2>Register</h2>

<?php if(!empty($errors)): ?>
  <div class="card" style="background:#fff0f0;color:#900;border-left:4px solid #f66;">
    <ul>
    <?php foreach($errors as $e): ?>
      <li><?php echo htmlspecialchars($e); ?></li>
    <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

  <form method="post" action="register.php" novalidate>
    <div class="form-row">
      <div class="form-group">
        <label><span class="req required-star">*</span>Name</label>
        <input type="text" name="name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" />
      </div>
      <div class="form-group">
        <label><span class="req required-star">*</span>Email</label>
        <input type="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"/>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><span class="req required-star">*</span>Phone</label>
        <input type="text" name="phone" required value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"/>
      </div>
      <div class="form-group">
        <label><span class="req required-star">*</span>Password</label>
        <input type="password" name="password" required placeholder="Password"/>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label><span class="req required-star">*</span>Confirm Password</label>
        <input type="password" name="cpassword" required placeholder="Confirm Password"/>
      </div>
    </div>

    <input type="submit" value="Register"/>
  </form>

  <p style="margin-top:10px;">Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php require 'footer.php'; ?>
