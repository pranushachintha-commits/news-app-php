<?php
// HOME: latest news from the database.
$pageTitle = 'Home - News App';
require 'includes/header.php';

$articles = $pdo->query('SELECT a.*, c.name AS category_name
                         FROM articles a JOIN categories c ON a.category_id = c.id
                         ORDER BY a.created_at DESC, a.id DESC')->fetchAll();
?>
<h2>Latest News</h2>
<?php if (is_logged_in()): ?>
  <p><a href="add-news.php">+ Add News</a></p>
<?php endif; ?>
<?php if (isset($_GET['msg'])): ?><p><?= e($_GET['msg']) ?></p><?php endif; ?>

<?php include 'includes/article_list.php'; ?>
<?php require 'includes/footer.php'; ?>
