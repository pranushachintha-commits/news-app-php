<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'News App') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <header class="container">
    <h1>News App</h1>
    <nav>
      <a href="index.php">Home</a> |
      <a href="search.php">Search</a> |
      <?php if (is_logged_in()): ?>
        <a href="add-news.php">Add News</a> |
        <a href="logout.php">Logout (<?= e($_SESSION['username']) ?>)</a>
      <?php else: ?>
        <a href="login.php">Login</a> |
        <a href="signup.php">Sign up</a>
      <?php endif; ?>
    </nav>
    <hr>
  </header>

  <main class="container">
