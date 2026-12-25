<?php
// index.php - Homepage: shows PUBLISHED posts from the database
require 'config.php';

$pageTitle = 'Home';
$catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$sql = "SELECT p.id, p.title, p.content, p.image_path, p.created_at, c.name AS category FROM posts p JOIN categories c ON p.category_id = c.id
WHERE p.status = 'published'";
$params = [];
if ($catId > 0) {
    $sql .= " AND c.id = ?";
    $params[] = $catId;
}
$sql .= " ORDER BY p.created_at DESC, p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

include 'includes/header.php';
?>

<div class="home-page">
  <section class="home-hero">
    <span class="home-kicker">TASTY EGYPT · RECIPES TO SHARE</span>
    <h1>Good food, made simple.</h1>
    <p>Egyptian favorites and everyday recipes, made for your table.</p>
  </section>

  <section class="recipe-section" id="recipes">
    <div class="recipe-heading">
      <div>
        <span class="section-kicker">THE RECIPE BOX</span>
        <h2><?= $catId > 0 ? 'A taste for today' : 'What sounds good?' ?></h2>
      </div>
      <p>Find a recipe for your next meal.</p>
    </div>

    <nav class="home-filters" aria-label="Filter recipes by category">
      <a href="index.php" class="home-filter <?= $catId === 0 ? 'active' : '' ?>">Everything</a>
      <?php foreach ($cats as $c): ?>
        <a href="index.php?cat=<?= (int)$c['id'] ?>" class="home-filter <?= $catId === (int)$c['id'] ? 'active' : '' ?>">
          <?= e($c['name']) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <?php if (count($posts) === 0): ?>
      <div class="home-empty">
        <span class="empty-mark" aria-hidden="true">✳</span>
        <h3>No recipes here just yet.</h3>
        <p>Try another category, or come back when something new is cooking.</p>
        <?php if ($catId > 0): ?><a href="index.php">See all recipes</a><?php endif; ?>
      </div>
    <?php else: ?>
      <div class="home-recipe-grid">
        <?php foreach ($posts as $index => $p): ?>
          <?php
            $firstLine = strtok($p['content'], "\n");
            $summary = strlen($firstLine) > 105 ? substr($firstLine, 0, 105) . '...' : $firstLine;
          ?>
          <article class="home-recipe-card">
            <a class="recipe-art recipe-art-<?= $index % 4 ?>" href="post.php?id=<?= (int)$p['id'] ?>" aria-label="Read <?= e($p['title']) ?>">
              <?php
                $legacyImages = [
                  'ful medames' => 'Full madmas.jpg',
                  'shakshuka' => 'shaksoka.jpg',
                  'koshari' => 'koshari.jpg',
                  'molokhia with chicken' => 'Molokia.jpg',
                  'basbousa' => 'Basbosa.jpg',
                ];
                $imagePath = $p['image_path'] ?? '';
                if ($imagePath === '') {
                    $imagePath = $legacyImages[strtolower(trim($p['title']))] ?? '';
                    if ($imagePath !== '') $imagePath = 'images/' . rawurlencode($imagePath);
                }
              ?>
              <?php if ($imagePath !== ''): ?>
                <img src="<?= e($imagePath) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
              <?php else: ?>
                <span class="recipe-image-placeholder" aria-hidden="true">Tasty Egypt</span>
              <?php endif; ?>
            </a>
            <div class="home-card-body">
              <div class="home-card-meta"><span><?= e($p['category']) ?></span><span><?= e(date('d M Y', strtotime($p['created_at']))) ?></span></div>
              <h3><a href="post.php?id=<?= (int)$p['id'] ?>"><?= e($p['title']) ?></a></h3>
              <p><?= e($summary) ?></p>
              <a class="recipe-read-link" href="post.php?id=<?= (int)$p['id'] ?>">Read the recipe <span aria-hidden="true">↗</span></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>

<?php include 'includes/footer.php'; ?>