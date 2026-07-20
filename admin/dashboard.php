<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$productCount = $pdo->query("SELECT COUNT(*) c FROM products")->fetch()['c'];
$orderCount = $pdo->query("SELECT COUNT(*) c FROM orders")->fetch()['c'];
$userCount = $pdo->query("SELECT COUNT(*) c FROM users WHERE role = 'customer'")->fetch()['c'];
$revenue = $pdo->query("SELECT COALESCE(SUM(total_amount),0) r FROM orders WHERE status != 'cancelled'")->fetch()['r'];

$recentOrders = $pdo->query("SELECT o.*, u.full_name FROM orders o
                              JOIN users u ON o.user_id = u.id
                              ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Smart Touch</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
  <?php include 'sidebar.php'; ?>

  <div class="admin-content">
    <h1>Dashboard</h1>

    <div class="stat-cards">
      <div class="stat-card"><div class="num"><?= $productCount ?></div><div class="label">Total Products</div></div>
      <div class="stat-card"><div class="num"><?= $orderCount ?></div><div class="label">Total Orders</div></div>
      <div class="stat-card"><div class="num"><?= $userCount ?></div><div class="label">Registered Customers</div></div>
      <div class="stat-card"><div class="num">Rs. <?= number_format($revenue, 0) ?></div><div class="label">Total Revenue</div></div>
    </div>

    <h2 style="margin-bottom:14px;">Recent Orders</h2>
    <table class="admin-table">
      <thead><tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td>#<?= $o['id'] ?></td>
          <td><?= h($o['full_name']) ?></td>
          <td>Rs. <?= number_format($o['total_amount'], 0) ?></td>
          <td><?= h(ucfirst($o['status'])) ?></td>
          <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
