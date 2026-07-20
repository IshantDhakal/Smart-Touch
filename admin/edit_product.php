<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';
requireAdmin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $discountPrice = $_POST['discount_price'] !== '' ? (float) $_POST['discount_price'] : null;
    $stock = (int) ($_POST['stock'] ?? 0);

    if (!$name || !$price) {
        $error = 'Product name and price are required.';
    } else {
        $upload = handleProductImageUpload('image', $product['image']);
        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $imageFilename = $upload['filename'] ?: 'no-image.png';
            $stmt = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, discount_price=?, stock=?, image=? WHERE id=?");
            $stmt->execute([$categoryId ?: null, $name, $description, $price, $discountPrice, $stock, $imageFilename, $id]);
            header('Location: products.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product - Smart Touch</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
  <?php include 'sidebar.php'; ?>

  <div class="admin-content">
    <h1>Edit Product</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-card" style="max-width:600px; margin:0;">
      <div class="form-group">
        <label>Current Image</label>
        <?php $currentUrl = productImageUrl($product['image'], '../'); ?>
        <?php if ($currentUrl): ?>
          <img src="<?= h($currentUrl) ?>" alt="<?= h($product['name']) ?>" style="width:120px; height:120px; object-fit:cover; border-radius:6px; margin-bottom:8px;">
        <?php else: ?>
          <div class="product-thumb" style="width:120px; height:120px; border-radius:6px; margin-bottom:8px;">No Image</div>
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label>Replace Image</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
        <small style="color:#777;">Leave empty to keep the current image.</small>
      </div>
      <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" required value="<?= h($product['name']) ?>">
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category_id">
          <option value="">-- Select Category --</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4"><?= h($product['description']) ?></textarea>
      </div>
      <div class="form-group">
        <label>Price (Rs.)</label>
        <input type="number" step="0.01" name="price" required value="<?= h($product['price']) ?>">
      </div>
      <div class="form-group">
        <label>Discount Price (Rs.) — optional</label>
        <input type="number" step="0.01" name="discount_price" value="<?= h($product['discount_price']) ?>">
      </div>
      <div class="form-group">
        <label>Stock Quantity</label>
        <input type="number" name="stock" required value="<?= h($product['stock']) ?>">
      </div>
      <button type="submit" class="btn btn-block">Update Product</button>
    </form>
  </div>
</div>
</body>
</html>
