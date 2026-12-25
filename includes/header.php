<?php

$isAdmin   = $isAdmin   ?? false;
$base      = $base      ?? '';
$pageTitle = $pageTitle ?? 'Tasty Egypt';
$current   = basename($_SERVER['SCRIPT_NAME']);

$menuCats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$pendingComments = 0;
if ($isAdmin) {
    $pendingComments = (int)$pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | Tasty Egypt</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <?php if ($isAdmin): ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <?php endif; ?>
  <link href="<?= $base ?>assets/style.css" rel="stylesheet">
</head>
<body class="<?= $isAdmin ? 'admin-body' : '' ?>">

<?php if ($isAdmin): ?>

<div class="admin-wrap">

  <aside class="admin-sidebar">
    <div class="offcanvas-lg offcanvas-start sidebar-inner" tabindex="-1" id="adminSidebar">

      <div class="offcanvas-header d-lg-none">
        <span class="fw-bold">🍲 Tasty Egypt</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                data-bs-target="#adminSidebar" aria-label="Close"></button>
      </div>

      <div class="offcanvas-body">
        <div class="sb-wrap">

          <a class="sb-brand d-none d-lg-flex" href="index.php">
            <span class="logo">🍲</span>
            <span><strong>Tasty Egypt</strong><small>Admin Panel</small></span>
          </a>

          <div class="sb-label">Main</div>
          <a class="sb-link <?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">
            <i class="bi bi-speedometer2"></i> Dashboard
          </a>

          <div class="sb-label">Content</div>
          <a class="sb-link <?= in_array($current, ['categories.php', 'edit_category.php'], true) ? 'active' : '' ?>" href="categories.php">
            <i class="bi bi-tags"></i> Categories
          </a>
          <a class="sb-link <?= in_array($current, ['posts.php', 'edit_post.php'], true) ? 'active' : '' ?>" href="posts.php">
            <i class="bi bi-journal-text"></i> All Posts
          </a>
          <a class="sb-link <?= $current === 'add_post.php' ? 'active' : '' ?>" href="add_post.php">
            <i class="bi bi-plus-circle"></i> Add Post
          </a>
          <a class="sb-link <?= $current === 'comments.php' ? 'active' : '' ?>" href="comments.php">
            <i class="bi bi-chat-dots"></i> Comments
            <?php if ($pendingComments > 0): ?>
              <span class="badge rounded-pill bg-danger"><?= $pendingComments ?></span>
            <?php endif; ?>
          </a>

          <div class="sb-label">Website</div>
          <a class="sb-link" href="../index.php">
            <i class="bi bi-box-arrow-up-right"></i> View Website
          </a>

          <div class="sb-note">
            <i class="bi bi-shield-exclamation"></i>
            No login on this panel. Use it locally with XAMPP only.
          </div>

        </div>
      </div>
    </div>
  </aside>

  <div class="admin-main">

    <header class="admin-topbar">
      <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button"
              data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-label="Open menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <h2 class="page-name h6 mb-0"><?= e($pageTitle) ?></h2>
      <div class="ms-auto d-flex align-items-center gap-2">
        <a class="btn btn-outline-secondary btn-sm d-none d-sm-inline-flex align-items-center gap-1" href="../index.php">
          <i class="bi bi-eye"></i> View Website
        </a>
        <span class="avatar" title="Administrator">A</span>
      </div>
    </header>

    <main class="admin-content">
      <?php show_flash(); ?>

<?php else: ?>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">🍲 Tasty Egypt</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu">
            <?php foreach ($menuCats as $c): ?>
              <li><a class="dropdown-item" href="<?= $base ?>index.php?cat=<?= (int)$c['id'] ?>"><?= e($c['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
      </ul>
      <a class="btn btn-light btn-sm" href="<?= $base ?>admin/index.php">Admin</a>
    </div>
  </div>
</nav>

<main class="container py-4">
<?php show_flash(); ?>
<?php endif; ?>
