<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    header('Location: products.php');
    exit;
}

$products = $pdo->query("SELECT p.*, c.name AS category_name FROM products p
                          LEFT JOIN categories c ON p.category_id = c.id
                          ORDER BY p.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Products - Smart Touch</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
  <?php include 'sidebar.php'; ?>

  <div class="admin-content">
    <h1>Manage Products</h1>
    <a href="add_product.php" class="btn" style="display:inline-block; margin-bottom:16px;">+ Add New Product</a>

    <table class="admin-table">
      <thead><tr><th>Image</th><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td>
            <?php $imgUrl = productImageUrl($p['image'], '../'); ?>
            <?php if ($imgUrl): ?>
              <img src="<?= h($imgUrl) ?>" alt="<?= h($p['name']) ?>" style="width:48px; height:48px; object-fit:cover; border-radius:4px;">
            <?php else: ?>
              <div style="width:48px; height:48px; background:#f0f0f0; border-radius:4px;"></div>
            <?php endif; ?>
          </td>
          <td><?= $p['id'] ?></td>
          <td><?= h($p['name']) ?></td>
          <td><?= h($p['category_name'] ?? '-') ?></td>
          <td>Rs. <?= number_format($p['discount_price'] ?: $p['price'], 0) ?></td>
          <td><?= $p['stock'] ?></td>
          <td>
            <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="products.php?delete=<?= $p['id'] ?>" class="btn btn-sm" style="background:#b3261e;" onclick="return confirm('Delete this product?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
