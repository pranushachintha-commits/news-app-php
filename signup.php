<?php
// SIGN UP: create a new user. The password is stored as a hash.
require 'includes/db.php';

$errors = [];
$full_name = $email = $username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';

    if ($full_name === '')                          $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (strlen($username) < 3)                      $errors[] = 'Username must be at least 3 characters.';
    if (strlen($password) < 6)                      $errors[] = 'Password must be at least 6 characters.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetchColumn()) {
            $errors[] = 'That username is already taken.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // one-way hash
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, username, password_hash) VALUES (?, ?, ?, ?)');
        $stmt->execute([$full_name, $email, $username, $hash]);
        header('Location: login.php?msg=' . urlencode('Account created. Please login.'));
        exit;
    }
}

$pageTitle = 'Sign up - News App';
require 'includes/header.php';
?>
<h2>Sign up</h2>
<?php foreach ($errors as $err): ?><p><strong><?= e($err) ?></strong></p><?php endforeach; ?>

<div class="row">
  <div class="col-12 col-md-6">
    <form method="post">
      <p>
        <label for="full_name" class="form-label">Full name</label>
        <input type="text" class="form-control" id="full_name" name="full_name" value="<?= e($full_name) ?>" required>
      </p>
      <p>
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
      </p>
      <p>
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" value="<?= e($username) ?>" required>
      </p>
      <p>
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </p>
      <button type="submit">Create account</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
