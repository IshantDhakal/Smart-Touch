<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Checkout';
$error = '';

$stmt = $pdo->prepare("SELECT ci.quantity, p.id AS product_id, p.name, p.price, p.discount_price, p.stock
                        FROM cart_items ci
                        JOIN products p ON ci.product_id = p.id
                        WHERE ci.user_id = ?");
$stmt->execute([currentUserId()]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

$total = 0;
foreach ($items as $it) {
    $unit = $it['discount_price'] ?: $it['price'];
    $total += $unit * $it['quantity'];
}

// fetch user's saved address for convenience
$stmt = $pdo->prepare("SELECT address, phone FROM users WHERE id = ?");
$stmt->execute([currentUserId()]);
$userInfo = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!$address || !$phone) {
        $error = 'Please provide a valid address and phone number.';
    } else {
        try {
            $pdo->beginTransaction();

            // verify stock again
            foreach ($items as $it) {
                if ($it['quantity'] > $it['stock']) {
                    throw new Exception("Not enough stock for {$it['name']}.");
                }
            }

            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, phone) VALUES (?, ?, ?, ?)");
            $stmt->execute([currentUserId(), $total, $address, $phone]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
            $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            foreach ($items as $it) {
                $unit = $it['discount_price'] ?: $it['price'];
                $itemStmt->execute([$orderId, $it['product_id'], $it['name'], $unit, $it['quantity']]);
                $stockStmt->execute([$it['quantity'], $it['product_id']]);
            }

            $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?")->execute([currentUserId()]);

            $pdo->commit();
            header('Location: order_success.php?order_id=' . $orderId);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h2 class="page-title">Checkout</h2>
<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

<div class="product-detail">
  <div>
    <h3 style="margin-bottom:14px;">Shipping Details</h3>
    <form method="POST">
      <div class="form-group">
        <label>Delivery Address</label>
        <textarea name="address" rows="3" required><?= h($userInfo['address'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="text" name="phone" required value="<?= h($userInfo['phone'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Payment Method</label>
        <select disabled><option>Cash on Delivery</option></select>
      </div>
      <button type="submit" class="btn btn-block">Place Order</button>
    </form>
  </div>

  <div>
    <h3 style="margin-bottom:14px;">Order Summary</h3>
    <?php foreach ($items as $it): $unit = $it['discount_price'] ?: $it['price']; ?>
      <div class="cart-summary" style="max-width:100%; margin:0 0 10px;">
        <div class="row"><span><?= h($it['name']) ?> × <?= $it['quantity'] ?></span><span>Rs. <?= number_format($unit * $it['quantity'], 0) ?></span></div>
      </div>
    <?php endforeach; ?>
    <div class="cart-summary" style="max-width:100%;">
      <div class="row total"><span>Total</span><span>Rs. <?= number_format($total, 0) ?></span></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
