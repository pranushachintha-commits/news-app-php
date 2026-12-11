<?php
// Prints a grid of articles. Expects $articles (array of rows).
?>
<div class="row">
  <?php foreach ($articles as $a): ?>
    <div class="col-12 col-md-4">
      <article>
        <?php if ($a['image']): ?>
          <img src="uploads/<?= e($a['image']) ?>" class="img-fluid" alt="<?= e($a['title']) ?>">
        <?php endif; ?>
        <h3><?= e($a['title']) ?></h3>
        <p><?= e($a['category_name']) ?></p>
        <p><?= e(mb_substr($a['content'], 0, 100)) ?>...</p>
        <?php if (is_logged_in()): ?>
          <a href="edit-news.php?id=<?= (int)$a['id'] ?>">Edit</a>
          <form method="post" action="delete.php" onsubmit="return confirm('Delete this news?');">
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <button type="submit">Delete</button>
          </form>
        <?php endif; ?>
      </article>
    </div>
  <?php endforeach; ?>
</div>
<?php if (!$articles): ?><p>No news found.</p><?php endif; ?>
