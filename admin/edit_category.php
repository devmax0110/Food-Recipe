<?php
require '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    flash('warning', 'Category not found.');
    header('Location: categories.php');
    exit;
}

$errors = [];
$name = $category['name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') $errors[] = 'Category name is required.';
    if (strlen($name) > 100) $errors[] = 'Category name must be 100 characters or less.';

    if (empty($errors)) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ? AND id != ?");
        $check->execute([$name, $id]);
        if ($check->fetchColumn() > 0) {
            $errors[] = 'Another category already uses this name.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
        flash('success', 'Category updated successfully.');
        header('Location: categories.php');
        exit;
    }
}

$pageTitle = 'Edit Category';
$isAdmin = true;
$base = '../';
include '../includes/header.php';
?>

<h1 class="h3 mb-4">Edit Category</h1>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card shadow-sm" style="max-width: 500px;">
  <div class="card-body">
    <form method="POST">
      <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input type="text" class="form-control" id="name" name="name"
               maxlength="100" value="<?= e($name) ?>" required>
      </div>
      <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> Update Category</button>
      <a href="categories.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
