<?php
// admin/categories.php - Add a category + display all categories
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        flash('danger', 'Category name is required.');
    } elseif (strlen($name) > 100) {
        flash('danger', 'Category name must be 100 characters or less.');
    } else {
        // prevent duplicates
        $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
        $check->execute([$name]);
        if ($check->fetchColumn() > 0) {
            flash('warning', 'This category already exists.');
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            flash('success', 'Category added successfully.');
        }
    }
    header('Location: categories.php');   // Post/Redirect/Get
    exit;
}

$cats = $pdo->query("SELECT c.id, c.name, COUNT(p.id) AS total_posts
                     FROM categories c
                     LEFT JOIN posts p ON p.category_id = c.id
                     GROUP BY c.id, c.name
                     ORDER BY c.id")->fetchAll();

$pageTitle = 'Categories';
$isAdmin = true;
$base = '../';
include '../includes/header.php';
?>

<h1 class="h3 mb-4">Categories</h1>

<div class="row g-4">
  <!-- Add category form -->
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-header fw-bold">Add New Category</div>
      <div class="card-body">
        <form method="POST">
          <div class="mb-3">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="name" name="name" maxlength="100" required>
          </div>
          <button type="submit" class="btn btn-brand w-100"><i class="bi bi-plus-lg"></i> Add Category</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Categories list -->
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header fw-bold">All Categories</div>
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead><tr><th>ID</th><th>Name</th><th>Posts</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach ($cats as $c): ?>
              <tr>
                <td><?= (int)$c['id'] ?></td>
                <td><?= e($c['name']) ?></td>
                <td><span class="badge bg-secondary"><?= (int)$c['total_posts'] ?></span></td>
                <td class="text-nowrap">
                  <a href="edit_category.php?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                  <?php if ((int)$c['total_posts'] === 0): ?>
                    <form action="delete_category.php" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this category?');">
                      <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                  <?php else: ?>
                    <button type="button" class="btn btn-sm btn-danger" disabled
                            title="This category still has posts"><i class="bi bi-trash"></i> Delete</button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
