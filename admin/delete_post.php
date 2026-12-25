<?php
// admin/delete_post.php - Deletes one post (POST only)
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: posts.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        flash('success', 'Post deleted successfully.');
    } else {
        flash('warning', 'Post not found.');
    }
} else {
    flash('danger', 'Invalid post ID.');
}

header('Location: posts.php');
exit;
