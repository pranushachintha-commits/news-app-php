<?php
// EDIT NEWS (login required). The news is chosen with ?id=
require 'includes/db.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ?');
$stmt->execute([$id]);
$article = $stmt->fetch();
if (!$article) { die('News not found.'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $content     = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);

    if ($title === '')            $errors[] = 'Title is required.';
    elseif (strlen($title) > 150) $errors[] = 'Title must be 150 characters or fewer.';
    if ($content === '')          $errors[] = 'Content is required.';
    $check = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
    $check->execute([$category_id]);
    if (!$check->fetchColumn())   $errors[] = 'Please choose a category.';

    $newImage = save_image($_FILES['image'], $errors);
    $image = $newImage ?? $article['image'];       // keep old image if no new one

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE articles SET category_id = ?, title = ?, content = ?, image = ? WHERE id = ?');
        $stmt->execute([$category_id, $title, $content, $image, $id]);
        header('Location: index.php?msg=' . urlencode('News updated.'));
        exit;
    }
    // show what the user typed again
    $article['title'] = $title;
    $article['content'] = $content;
    $article['category_id'] = $category_id;
}

$cats = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$pageTitle = 'Edit News - News App';
require 'includes/header.php';
?>
<h2>Edit News</h2>
<?php foreach ($errors as $err): ?><p><strong><?= e($err) ?></strong></p><?php endforeach; ?>

<div class="row">
  <div class="col-12 col-md-8">
    <form method="post" enctype="multipart/form-data">
      <p>
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="<?= e($article['title']) ?>" required>
      </p>
      <p>
        <label for="category_id" class="form-label">Category</label>
        <select class="form-select" id="category_id" name="category_id" required>
          <option value="">-- choose --</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $c['id'] == $article['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </p>
      <p>
        <label for="content" class="form-label">Content</label>
        <textarea class="form-control" id="content" name="content" rows="8" required><?= e($article['content']) ?></textarea>
      </p>
      <p>
        <label for="image" class="form-label">Image</label><br>
        <?php if ($article['image']): ?>
          <img src="uploads/<?= e($article['image']) ?>" width="200" alt="Current image"><br>
          <small>Current image. Choose a new file only to replace it.</small>
        <?php endif; ?>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
      </p>
      <button type="submit">Save changes</button>
      <a href="index.php">Cancel</a>
    </form>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
