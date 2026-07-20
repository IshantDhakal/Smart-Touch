<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload.php';

$pageTitle = 'Home';

// ---- Build query based on filters ----
$where = [];
$params = [];

if (!empty($_GET['q'])) {
    $where[] = "p.name LIKE :q";
    $params[':q'] = '%' . $_GET['q'] . '%';
}
if (!empty($_GET['category'])) {
    $where[] = "p.category_id = :cat";
    $params[':cat'] = (int) $_GET['category'];
}

$sql = "SELECT p.*, c.name AS category_name FROM products p
        LEFT JOIN categories c ON p.category_id = c.id";
if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$wishlistedIds = [];
if (isLoggedIn()) {
    $wstmt = $pdo->prepare("SELECT product_id FROM wishlist_items WHERE user_id = ?");
    $wstmt->execute([currentUserId()]);
    $wishlistedIds = array_column($wstmt->fetchAll(), 'product_id');
}

require_once __DIR__ . '/includes/header.php';
?>

<?php if (empty($_GET['q']) && empty($_GET['category'])): ?>
<div class="banner">
  <h1>Welcome to Smart Touch</h1>
  <p>Best deals on electronics, fashion, home essentials and more — all in one place.</p>
</div>
<?php endif; ?>

<h2 class="page-title">
  <?= !empty($_GET['q']) ? 'Search results for "' . h($_GET['q']) . '"' : 'Featured Products' ?>
</h2>

<div class="product-grid">
  <?php if (empty($products)): ?>
    <p>No products found.</p>
  <?php endif; ?>

  <?php foreach ($products as $p): ?>
    <div class="product-card">
      <a href="product.php?id=<?= $p['id'] ?>">
        <?php $imgUrl = productImageUrl($p['image']); ?>
        <?php if ($imgUrl): ?>
          <div class="product-thumb"><img src="<?= h($imgUrl) ?>" alt="<?= h($p['name']) ?>"></div>
        <?php else: ?>
          <div class="product-thumb">No Image</div>
        <?php endif; ?>
      </a>
      <div class="product-info">
        <a href="product.php?id=<?= $p['id'] ?>"><h3><?= h($p['name']) ?></h3></a>
        <div class="price-row">
          <?php if ($p['discount_price']): ?>
            <span class="price-new">Rs. <?= number_format($p['discount_price'], 0) ?></span>
            <span class="price-old">Rs. <?= number_format($p['price'], 0) ?></span>
            <span class="discount-badge">
              -<?= round((1 - $p['discount_price'] / $p['price']) * 100) ?>%
            </span>
          <?php else: ?>
            <span class="price-new">Rs. <?= number_format($p['price'], 0) ?></span>
          <?php endif; ?>
        </div>
        <button class="btn btn-block add-to-cart-btn" data-id="<?= $p['id'] ?>">Add to Cart</button>
        <?php if (isLoggedIn()): $inWishlist = in_array($p['id'], $wishlistedIds); ?>
          <button class="btn btn-outline btn-block wishlist-btn" data-id="<?= $p['id'] ?>" data-active="<?= $inWishlist ? 1 : 0 ?>" style="margin-top:8px;">
            <?= $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' ?>
          </button>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
