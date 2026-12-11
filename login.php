<?php
// LOGIN: check username and password.
require 'includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // password_verify compares the typed password with the stored hash
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Invalid username or password.';
}

$pageTitle = 'Login - News App';
require 'includes/header.php';
?>
<h2>Login</h2>
<?php if (isset($_GET['msg'])): ?><p><?= e($_GET['msg']) ?></p><?php endif; ?>
<?php if ($error): ?><p><strong><?= e($error) ?></strong></p><?php endif; ?>

<div class="row">
  <div class="col-12 col-md-6">
    <form method="post">
      <p>
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required>
      </p>
      <p>
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </p>
      <button type="submit">Login</button>
    </form>
    <p>New here? <a href="signup.php">Create an account</a></p>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
