<?php
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: categories.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $check = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
    $check->execute([$id]);

    if ($check->fetchColumn() > 0) {
        flash('warning', 'Cannot delete this category because it still has posts. Delete or move its posts first.');
    } else {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        if ($stmt->rowCount() > 0) {
            flash('success', 'Category deleted successfully.');
        } else {
            flash('warning', 'Category not found.');
        }
    }
} else {
    flash('danger', 'Invalid category ID.');
}

header('Location: categories.php');
exit;
