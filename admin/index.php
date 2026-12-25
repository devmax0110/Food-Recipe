<?php
require '../config.php';

$totalCats  = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalPosts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$published  = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$drafts     = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn();

$recentPosts = $pdo->query("SELECT p.id, p.title, p.status, c.name AS category
                            FROM posts p
                            JOIN categories c ON p.category_id = c.id
                            ORDER BY p.id DESC LIMIT 5")->fetchAll();

$recentComments = $pdo->query("SELECT cm.author, cm.content, cm.status, p.title
                               FROM comments cm
                               JOIN posts p ON cm.post_id = p.id
                               ORDER BY cm.id DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard';
$isAdmin = true;
$base = '../';
include '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Welcome back 👋</h1>
    <p class="text-muted mb-0">Here is what is happening on Tasty Egypt today.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="add_post.php" class="btn btn-brand"><i class="bi bi-plus-lg"></i> New Post</a>
    <a href="categories.php" class="btn btn-outline-secondary"><i class="bi bi-tags"></i> Categories</a>
  </div>
</div>

<div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
  <div class="col">
    <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
      <span class="stat-icon stat-sand"><i class="bi bi-tags"></i></span>
      <div><div class="num"><?= (int)$totalCats ?></div><div class="text-muted small">Categories</div></div>
    </div></div>
  </div>
  <div class="col">
    <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
      <span class="stat-icon stat-brown"><i class="bi bi-journal-text"></i></span>
      <div><div class="num"><?= (int)$totalPosts ?></div><div class="text-muted small">Total Posts</div></div>
    </div></div>
  </div>
  <div class="col">
    <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
      <span class="stat-icon stat-olive"><i class="bi bi-check2-circle"></i></span>
      <div><div class="num"><?= (int)$published ?></div><div class="text-muted small">Published</div></div>
    </div></div>
  </div>
  <div class="col">
    <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
      <span class="stat-icon stat-mustard"><i class="bi bi-pencil-square"></i></span>
      <div><div class="num"><?= (int)$drafts ?></div><div class="text-muted small">Drafts</div></div>
    </div></div>
  </div>
  <div class="col">
    <a href="comments.php?status=pending" class="text-decoration-none">
      <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
        <span class="stat-icon stat-brick"><i class="bi bi-chat-dots"></i></span>
        <div><div class="num"><?= $pendingComments ?></div><div class="text-muted small">Pending Comments</div></div>
      </div></div>
    </a>
  </div>
</div>

<div class="row g-4">

  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Recent Posts</span>
        <a href="posts.php" class="small">View all</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Title</th><th>Category</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($recentPosts as $p): ?>
              <tr>
                <td class="fw-semibold"><?= e($p['title']) ?></td>
                <td><?= e($p['category']) ?></td>
                <td>
                  <?php if ($p['status'] === 'published'): ?>
                    <span class="badge bg-success">Published</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Draft</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Latest Comments</span>
        <a href="comments.php" class="small">Manage</a>
      </div>
      <ul class="list-group list-group-flush">
        <?php if (count($recentComments) === 0): ?>
          <li class="list-group-item text-muted">No comments yet.</li>
        <?php endif; ?>
        <?php foreach ($recentComments as $cm): ?>
          <li class="list-group-item">
            <div class="d-flex justify-content-between">
              <strong><?= e($cm['author']) ?></strong>
              <?php if ($cm['status'] === 'approved'): ?>
                <span class="badge bg-success">Approved</span>
              <?php elseif ($cm['status'] === 'rejected'): ?>
                <span class="badge bg-danger">Rejected</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark">Pending</span>
              <?php endif; ?>
            </div>
            <div class="small text-muted">on <?= e($cm['title']) ?></div>
            <div class="small mt-1"><?= e(strlen($cm['content']) > 70 ? substr($cm['content'], 0, 70) . '...' : $cm['content']) ?></div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
