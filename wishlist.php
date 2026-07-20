<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload.php';
requireLogin();

$pageTitle = 'My Wishlist';

$stmt = $pdo->prepare("SELECT w.id AS wishlist_id, p.* FROM wishlist_items w
                        JOIN products p ON w.product_id = p.id
                        WHERE w.user_id = ?
                        ORDER BY w.added_at DESC");
$stmt->execute([currentUserId()]);
$items = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<h2 class="page-title">My Wishlist</h2>

<?php if (empty($items)): ?>
  <p>Your wishlist is empty. <a href="index.php">Browse products</a></p>
<?php else: ?>
<div class="product-grid">
  <?php foreach ($items as $p): ?>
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
          <?php else: ?>
            <span class="price-new">Rs. <?= number_format($p['price'], 0) ?></span>
          <?php endif; ?>
        </div>
        <button class="btn btn-block add-to-cart-btn" data-id="<?= $p['id'] ?>">Add to Cart</button>
        <button class="btn btn-outline btn-block wishlist-btn" data-id="<?= $p['id'] ?>" data-active="1" style="margin-top:8px;">Remove from Wishlist</button>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
