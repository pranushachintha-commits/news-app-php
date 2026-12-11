<?php
// DELETE news (login required, POST only).
require 'includes/db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    $stmt = $pdo->prepare('SELECT image FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists(__DIR__ . '/uploads/' . $img)) {
        unlink(__DIR__ . '/uploads/' . $img);        // remove the image file too
    }

    $stmt = $pdo->prepare('DELETE FROM articles WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: index.php?msg=' . urlencode('News deleted.'));
exit;
