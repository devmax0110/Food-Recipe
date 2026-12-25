<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT p.*, c.name AS category
                       FROM posts p
                       JOIN categories c ON p.category_id = c.id
                       WHERE p.id = ? AND p.status = 'published'");
$stmt->execute([$id]);
$post = $stmt->fetch();

$errors = [];
$author = '';
$commentText = '';

if ($post && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $author      = trim($_POST['author'] ?? '');
    $commentText = trim($_POST['content'] ?? '');

    if ($author === '') $errors[] = 'Your name is required.';
    if (strlen($author) > 100) $errors[] = 'Your name is too long.';
    if ($commentText === '') $errors[] = 'Comment is required.';
    if (strlen($commentText) > 2000) $errors[] = 'Comment is too long.';

    if (empty($errors)) {
        $ins = $pdo->prepare("INSERT INTO comments (post_id, author, content) VALUES (?, ?, ?)");
        $ins->execute([$post['id'], $author, $commentText]);
        flash('success', 'Thank you! Your comment will appear after the admin approves it.');
        header('Location: post.php?id=' . (int)$post['id']);
        exit;
    }
}

$comments = [];
if ($post) {
    $cs = $pdo->prepare("SELECT author, content, created_at FROM comments
                         WHERE post_id = ? AND status = 'approved'
                         ORDER BY created_at DESC, id DESC");
    $cs->execute([$post['id']]);
    $comments = $cs->fetchAll();
}

$pageTitle = $post ? $post['title'] : 'Recipe not found';
include 'includes/header.php';
?>

<?php if (!$post): ?>
  <div class="alert alert-warning">Sorry, this recipe was not found.</div>
  <a href="index.php" class="btn btn-brand">← Back to Home</a>
<?php else: ?>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="index.php?cat=<?= (int)$post['category_id'] ?>"><?= e($post['category']) ?></a></li>
      <li class="breadcrumb-item active"><?= e($post['title']) ?></li>
    </ol>
  </nav>

  <article class="card shadow-sm border-0">
    <div class="card-body p-4">
      <span class="badge badge-cat mb-2"><?= e($post['category']) ?></span>
      <h1 class="h2"><?= e($post['title']) ?></h1>
      <p class="text-muted small">📅 <?= e(date('d M Y', strtotime($post['created_at']))) ?></p>
      <hr>
      <div class="recipe-content"><?= e($post['content']) ?></div>
    </div>
  </article>

  <section class="mt-4">
    <h2 class="h4 mb-3">💬 Comments (<?= count($comments) ?>)</h2>

    <?php if (count($comments) === 0): ?>
      <p class="text-muted">No comments yet. Be the first to comment!</p>
    <?php else: ?>
      <?php foreach ($comments as $cm): ?>
        <div class="card shadow-sm border-0 mb-2">
          <div class="card-body py-3">
            <div class="d-flex justify-content-between">
              <strong>👤 <?= e($cm['author']) ?></strong>
              <small class="text-muted"><?= e(date('d M Y, H:i', strtotime($cm['created_at']))) ?></small>
            </div>
            <div class="recipe-content mt-1"><?= e($cm['content']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="card shadow-sm mt-4">
      <div class="card-header fw-bold">Leave a comment</div>
      <div class="card-body">
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label for="author" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="author" name="author"
                   maxlength="50" value="<?= e($author) ?>" required>
          </div>
          <div class="mb-3">
            <label for="content" class="form-label">Comment</label>
            <textarea class="form-control" id="content" name="content" rows="3"
                      maxlength="1000" required><?= e($commentText) ?></textarea>
          </div>
          <button type="submit" class="btn btn-brand">Post Comment</button>
          <div class="form-text mt-2">Your comment will be visible after the admin approves it.</div>
        </form>
      </div>
    </div>
  </section>

  <a href="index.php" class="btn btn-outline-secondary mt-3">← Back to all recipes</a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
