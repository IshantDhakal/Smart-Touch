<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Order Confirmed';
$orderId = (int) ($_GET['order_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, currentUserId()]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="form-card" style="text-align:center; max-width:500px;">
  <h2 style="color:#1b5e9e;">Order Placed Successfully!</h2>
  <p style="margin:14px 0;">Thank you for shopping with Smart Touch.</p>
  <p>Order ID: <strong>#<?= $order['id'] ?></strong></p>
  <p>Total: <strong>Rs. <?= number_format($order['total_amount'], 0) ?></strong></p>
  <p>Status: <strong><?= h(ucfirst($order['status'])) ?></strong></p>
  <a href="orders.php" class="btn" style="display:inline-block; margin-top:20px;">View My Orders</a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
