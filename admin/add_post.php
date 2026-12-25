<?php
require '../config.php';

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$errors = [];
$title = $content = '';
$category_id = 0;
$status = 'published';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $content     = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status      = $_POST['status'] ?? '';

    if ($title === '') $errors[] = 'Title is required.';
    if (strlen($title) > 150) $errors[] = 'Title must be 150 characters or less.';
    if ($content === '') $errors[] = 'Content is required.';
    if (!in_array($status, ['published', 'draft'], true)) $errors[] = 'Invalid status.';

    $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE id = ?");
    $check->execute([$category_id]);
    if ($check->fetchColumn() == 0) $errors[] = 'Please choose a valid category.';

    if (empty($errors)) {
        $uploadError = '';
        $imagePath = save_recipe_image($_FILES['image'] ?? null, $uploadError);
        if ($uploadError !== '') $errors[] = $uploadError;
        if (empty($errors)) {
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, image_path, category_id, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $content, $imagePath, $category_id, $status]);
            flash('success', 'Post added successfully.');
            header('Location: posts.php');
            exit;
        }
    }
}

$pageTitle = 'Add Post';
$isAdmin = true;
$base = '../';
include '../includes/header.php';
?>

<h1 class="h3 mb-4">Add New Post</h1>

<?php if (count($cats) === 0): ?>
  <div class="alert alert-warning">
    You must <a href="categories.php">add a category</a> before adding a post.
  </div>
<?php else: ?>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="title" class="form-label">Title</label>
          <input type="text" class="form-control" id="title" name="title"
                 maxlength="150" value="<?= e($title) ?>" required>
        </div>
        <div class="mb-3">
          <label for="content" class="form-label">Content (ingredients and steps)</label>
          <textarea class="form-control" id="content" name="content" rows="8" required><?= e($content) ?></textarea>
        </div>
        <div class="mb-3">
          <label for="image" class="form-label">Recipe image <span class="text-muted">(optional, JPG / PNG / WebP up to 5 MB)</span></label>
          <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select" id="category_id" name="category_id" required>
              <option value="">-- Choose category --</option>
              <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= $category_id === (int)$c['id'] ? 'selected' : '' ?>>
                  <?= e($c['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
              <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
              <option value="draft"     <?= $status === 'draft'     ? 'selected' : '' ?>>Draft</option>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> Save Post</button>
        <a href="posts.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  </div>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>
