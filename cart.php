<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Your Cart';

// Handle update quantity / remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['qty'] as $cartId => $qty) {
            $qty = max(1, (int) $qty);
            $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$qty, (int) $cartId, currentUserId()]);
        }
    } elseif (isset($_POST['remove_id'])) {
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
        $stmt->execute([(int) $_POST['remove_id'], currentUserId()]);
    }
    header('Location: cart.php');
    exit;
}

$stmt = $pdo->prepare("SELECT ci.id AS cart_id, ci.quantity, p.id AS product_id, p.name, p.price, p.discount_price, p.stock
                        FROM cart_items ci
                        JOIN products p ON ci.product_id = p.id
                        WHERE ci.user_id = ?");
$stmt->execute([currentUserId()]);
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as $it) {
    $unit = $it['discount_price'] ?: $it['price'];
    $total += $unit * $it['quantity'];
}

require_once __DIR__ . '/includes/header.php';
?>

<h2 class="page-title">Your Cart</h2>

<?php if (empty($items)): ?>
  <p>Your cart is empty. <a href="index.php">Continue shopping</a></p>
<?php else: ?>

<form method="POST">
  <table class="cart-table">
    <thead>
      <tr><th>Product</th><th>Unit Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): $unit = $it['discount_price'] ?: $it['price']; ?>
      <tr>
        <td><a href="product.php?id=<?= $it['product_id'] ?>"><?= h($it['name']) ?></a></td>
        <td>Rs. <?= number_format($unit, 0) ?></td>
        <td>
          <input type="number" name="qty[<?= $it['cart_id'] ?>]" value="<?= $it['quantity'] ?>" min="1" max="<?= $it['stock'] ?>" style="width:70px; padding:6px;">
        </td>
        <td>Rs. <?= number_format($unit * $it['quantity'], 0) ?></td>
        <td>
          <button type="submit" name="remove_id" value="<?= $it['cart_id'] ?>" class="btn btn-outline btn-sm" onclick="return confirm('Remove this item?')">Remove</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div style="margin-top:14px;">
    <button type="submit" name="update" value="1" class="btn btn-outline">Update Cart</button>
  </div>
</form>

<div class="cart-summary">
  <div class="row"><span>Subtotal</span><span>Rs. <?= number_format($total, 0) ?></span></div>
  <div class="row"><span>Shipping</span><span>Free</span></div>
  <div class="row total"><span>Total</span><span>Rs. <?= number_format($total, 0) ?></span></div>
  <a href="checkout.php" class="btn btn-block" style="margin-top:14px; display:block; text-align:center;">Proceed to Checkout</a>
</div>

<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
