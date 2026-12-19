<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p
                        LEFT JOIN categories c ON p.category_id = c.id
                        WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

$inWishlist = false;
if (isLoggedIn()) {
    $wstmt = $pdo->prepare("SELECT id FROM wishlist_items WHERE user_id = ? AND product_id = ?");
    $wstmt->execute([currentUserId(), $product['id']]);
    $inWishlist = (bool) $wstmt->fetch();
}

$pageTitle = $product['name'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="product-detail">
  <?php $imgUrl = productImageUrl($product['image']); ?>
  <?php if ($imgUrl): ?>
    <div class="product-thumb"><img src="<?= h($imgUrl) ?>" alt="<?= h($product['name']) ?>"></div>
  <?php else: ?>
    <div class="product-thumb">No Image</div>
  <?php endif; ?>
 
  <div>
    <p style="color:#888; font-size:13px; margin-bottom:6px;"><?= h($product['category_name'] ?? 'Uncategorized') ?></p>
    <h1><?= h($product['name']) ?></h1>

    <div class="price-row" style="margin-top:14px;">
      <?php if ($product['discount_price']): ?>
        <span class="price-new" style="font-size:26px;">Rs. <?= number_format($product['discount_price'], 0) ?></span>
        <span class="price-old">Rs. <?= number_format($product['price'], 0) ?></span>
        <span class="discount-badge">
          -<?= round((1 - $product['discount_price'] / $product['price']) * 100) ?>%
        </span>
      <?php else: ?>
        <span class="price-new" style="font-size:26px;">Rs. <?= number_format($product['price'], 0) ?></span>
      <?php endif; ?>
    </div>

    <p class="desc"><?= nl2br(h($product['description'])) ?></p>
    <p style="font-size:14px; color:<?= $product['stock'] > 0 ? '#1b873f' : '#b3261e' ?>;">
      <?= $product['stock'] > 0 ? $product['stock'] . ' in stock' : 'Out of stock' ?>
    </p>

    <form action="add_to_cart.php" method="POST">
      <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
      <div class="qty-selector">
        <button type="button" class="btn btn-outline btn-sm qty-minus">−</button>
        <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
        <button type="button" class="btn btn-outline btn-sm qty-plus">+</button>
      </div>
      <button type="submit" class="btn" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>Add to Cart</button>
    </form>

    <?php if (isLoggedIn()): ?>
      <button class="btn btn-outline wishlist-btn" data-id="<?= $product['id'] ?>" data-active="<?= $inWishlist ? 1 : 0 ?>" style="margin-top:10px;">
        <?= $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' ?>
      </button>
    <?php else: ?>
      <a href="login.php" class="btn btn-outline" style="margin-top:10px; display:inline-block;">Login to save to Wishlist</a>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
