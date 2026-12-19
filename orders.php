<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'My Orders';

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([currentUserId()]);
$orders = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<h2 class="page-title">My Orders</h2>

<?php if (empty($orders)): ?>
  <p>You haven't placed any orders yet. <a href="index.php">Start shopping</a></p>
<?php else: ?>
<table class="cart-table">
  <thead>
    <tr><th>Order ID</th><th>Date</th><th>Total</th><th>Status</th></tr>
  </thead>
  <tbody>
    <?php foreach ($orders as $o): ?>
    <tr>
      <td>#<?= $o['id'] ?></td>
      <td><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></td>
      <td>Rs. <?= number_format($o['total_amount'], 0) ?></td>
      <td><span style="text-transform:capitalize;"><?= h($o['status']) ?></span></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
