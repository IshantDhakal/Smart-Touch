<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar">
  <h2>Admin Panel</h2>
  <a href="dashboard.php" class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
  <a href="products.php" class="<?= $current === 'products.php' ? 'active' : '' ?>">Products</a>
  <a href="add_product.php" class="<?= $current === 'add_product.php' ? 'active' : '' ?>">Add Product</a>
  <a href="orders.php" class="<?= $current === 'orders.php' ? 'active' : '' ?>">Orders</a>
  <a href="../index.php">View Site</a>
  <a href="../logout.php">Logout</a>
</div>
