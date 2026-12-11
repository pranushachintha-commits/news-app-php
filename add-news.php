<?php
// ADD NEWS (login required).
require 'includes/db.php';
require_login();

$errors = [];
$title = $content = '';
$category_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $content     = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);

    // Validation (server side)
    if ($title === '')            $errors[] = 'Title is required.';
    elseif (strlen($title) > 150) $errors[] = 'Title must be 150 characters or fewer.';
    if ($content === '')          $errors[] = 'Content is required.';
    $check = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
    $check->execute([$category_id]);
    if (!$check->fetchColumn())   $errors[] = 'Please choose a category.';

    $image = save_image($_FILES['image'], $errors);

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO articles (category_id, title, content, image) VALUES (?, ?, ?, ?)');
        $stmt->execute([$category_id, $title, $content, $image]);
        header('Location: index.php?msg=' . urlencode('News added.'));
        exit;
    }
}

$cats = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$pageTitle = 'Add News - News App';
require 'includes/header.php';
?>
<h2>Add News</h2>
<?php foreach ($errors as $err): ?><p><strong><?= e($err) ?></strong></p><?php endforeach; ?>

<div class="row">
  <div class="col-12 col-md-8">
    <form method="post" enctype="multipart/form-data">
      <p>
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="<?= e($title) ?>" required>
      </p>
      <p>
        <label for="category_id" class="form-label">Category</label>
        <select class="form-select" id="category_id" name="category_id" required>
          <option value="">-- choose --</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $c['id'] == $category_id ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </p>
      <p>
        <label for="content" class="form-label">Content</label>
        <textarea class="form-control" id="content" name="content" rows="8" required><?= e($content) ?></textarea>
      </p>
      <p>
        <label for="image" class="form-label">Image</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
      </p>
      <button type="submit">Save</button>
      <a href="index.php">Cancel</a>
    </form>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
