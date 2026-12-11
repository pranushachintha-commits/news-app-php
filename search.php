<?php
// SEARCH: find news whose title or content contains the typed word.
$pageTitle = 'Search - News App';
require 'includes/header.php';

$q = trim($_GET['q'] ?? '');
$articles = [];
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT a.*, c.name AS category_name
                           FROM articles a JOIN categories c ON a.category_id = c.id
                           WHERE a.title LIKE ? OR a.content LIKE ?
                           ORDER BY a.created_at DESC');
    $like = '%' . $q . '%';            // the % signs go in the data, not in the SQL
    $stmt->execute([$like, $like]);
    $articles = $stmt->fetchAll();
}
?>
<h2>Search</h2>
<form action="search.php" method="get">
  <div class="row">
    <div class="col-12 col-md-8">
      <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Type a word">
    </div>
    <div class="col-12 col-md-4">
      <button type="submit">Search</button>
    </div>
  </div>
</form>
<hr>
<?php if ($q !== ''): ?>
  <h3>Results for "<?= e($q) ?>"</h3>
  <p><?= count($articles) ?> result(s) found</p>
  <?php include 'includes/article_list.php'; ?>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
