<?php
require '../config.php';

$filter  = $_GET['status'] ?? 'all';
$allowed = ['all', 'pending', 'approved', 'rejected'];
if (!in_array($filter, $allowed, true)) {
    $filter = 'all';
}

$counts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
$rows = $pdo->query("SELECT status, COUNT(*) AS total FROM comments GROUP BY status")->fetchAll();
foreach ($rows as $r) {
    $counts[$r['status']] = (int)$r['total'];
    $counts['all'] += (int)$r['total'];
}

$sql = "SELECT cm.id, cm.author, cm.content, cm.status, cm.created_at, p.id AS post_id, p.title
        FROM comments cm
        JOIN posts p ON cm.post_id = p.id";
$params = [];
if ($filter !== 'all') {
    $sql .= " WHERE cm.status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY cm.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$comments = $stmt->fetchAll();

$pageTitle = 'Comments';
$isAdmin = true;
$base = '../';
include '../includes/header.php';
?>

<h1 class="h3 mb-4">Comments</h1>

<ul class="nav nav-pills mb-3">
  <?php foreach ($allowed as $tab): ?>
    <li class="nav-item">
      <a class="nav-link <?= $filter === $tab ? 'active' : '' ?>" href="comments.php?status=<?= $tab ?>">
        <?= ucfirst($tab) ?> <span class="badge bg-secondary"><?= $counts[$tab] ?></span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-striped align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Recipe</th>
          <th>Author</th>
          <th>Comment</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($comments) === 0): ?>
          <tr><td colspan="7" class="text-center text-muted">No comments here.</td></tr>
        <?php endif; ?>

        <?php foreach ($comments as $c): ?>
          <tr>
            <td><?= (int)$c['id'] ?></td>
            <td><a href="../post.php?id=<?= (int)$c['post_id'] ?>"><?= e($c['title']) ?></a></td>
            <td><?= e($c['author']) ?></td>
            <td style="min-width: 220px;"><?= nl2br(e($c['content'])) ?></td>
            <td>
              <?php if ($c['status'] === 'approved'): ?>
                <span class="badge bg-success">Approved</span>
              <?php elseif ($c['status'] === 'rejected'): ?>
                <span class="badge bg-danger">Rejected</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark">Pending</span>
              <?php endif; ?>
            </td>
            <td><?= e(date('d M Y', strtotime($c['created_at']))) ?></td>
            <td class="text-nowrap">
              <form action="comment_action.php" method="POST" class="d-inline">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <input type="hidden" name="return" value="<?= e($filter) ?>">
                <?php if ($c['status'] !== 'approved'): ?>
                  <button type="submit" name="action" value="approve" class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Approve</button>
                <?php endif; ?>
                <?php if ($c['status'] !== 'rejected'): ?>
                  <button type="submit" name="action" value="reject" class="btn btn-sm btn-warning"><i class="bi bi-x-lg"></i> Reject</button>
                <?php endif; ?>
                <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this comment?');"><i class="bi bi-trash"></i> Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
