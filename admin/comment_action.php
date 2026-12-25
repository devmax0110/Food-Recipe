<?php
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: comments.php');
    exit;
}

$id     = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
$return = $_POST['return'] ?? 'all';

if (!in_array($return, ['all', 'pending', 'approved', 'rejected'], true)) {
    $return = 'all';
}

if ($id <= 0) {
    flash('danger', 'Invalid comment ID.');
} elseif ($action === 'approve') {
    $stmt = $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?");
    $stmt->execute([$id]);
    flash('success', 'Comment approved.');
} elseif ($action === 'reject') {
    $stmt = $pdo->prepare("UPDATE comments SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$id]);
    flash('warning', 'Comment rejected.');
} elseif ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$id]);
    flash('success', 'Comment deleted.');
} else {
    flash('danger', 'Invalid action.');
}

header('Location: comments.php?status=' . $return);
exit;
