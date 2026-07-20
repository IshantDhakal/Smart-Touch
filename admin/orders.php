<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], (int) $_POST['order_id']]);
    header('Location: orders.php');
    exit;
}

$orders = $pdo->query("SELECT o.*, u.full_name, u.email FROM orders o
                        JOIN users u ON o.user_id = u.id
                        ORDER BY o.created_at DESC")->fetchAll();
$statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Orders - Smart Touch</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
  <?php include 'sidebar.php'; ?>

  <div class="admin-content">
    <h1>Manage Orders</h1>

    <table class="admin-table">
      <thead><tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Address</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= $o['id'] ?></td>
          <td><?= h($o['full_name']) ?><br><small style="color:#888;"><?= h($o['email']) ?></small></td>
          <td>Rs. <?= number_format($o['total_amount'], 0) ?></td>
          <td><?= h($o['shipping_address']) ?><br><small><?= h($o['phone']) ?></small></td>
          <td>
            <form method="POST" style="display:flex; gap:6px;">
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
              <select name="status" onchange="this.form.submit()">
                <?php foreach ($statuses as $s): ?>
                  <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
          <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
