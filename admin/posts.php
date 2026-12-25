<?php
require '../config.php';

$posts = $pdo->query("SELECT p.id, p.title, p.status, p.created_at, c.name AS category
  FROM posts p
  JOIN categories c ON p.category_id = c.id
  ORDER BY p.id DESC")->fetchAll();

$pageTitle = 'All Posts';
$isAdmin = true;
$base = '../';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">All Posts</h1>
  <a href="add_post.php" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Add New Post</a>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-striped align-middle mb-0">
      <thead>
        <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
      </thead>
      <tbody>
        <?php if (count($posts) === 0): ?>
          <tr><td colspan="6" class="text-center text-muted">No posts yet.</td></tr>
        <?php endif; ?>

        <?php foreach ($posts as $p): ?>
          <tr>
            <td><?= (int)$p['id'] ?></td>
            <td><?= e($p['title']) ?></td>
            <td><?= e($p['category']) ?></td>
            <td>
              <?php if ($p['status'] === 'published'): ?>
                <span class="badge bg-success">Published</span>
              <?php else: ?>
                <span class="badge bg-secondary">Draft</span>
              <?php endif; ?>
            </td>
            <td><?= e(date('d M Y', strtotime($p['created_at']))) ?></td>
            <td class="text-nowrap">
              <?php if ($p['status'] === 'published'): ?>
                <a href="../post.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> View</a>
              <?php endif; ?>
              <a href="edit_post.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
              <!-- Delete uses POST + JavaScript confirmation -->
              <form action="delete_post.php" method="POST" class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this post?');">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
