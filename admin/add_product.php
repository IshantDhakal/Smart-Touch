<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';
requireAdmin();

$error = '';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $discountPrice = $_POST['discount_price'] !== '' ? (float) $_POST['discount_price'] : null;
    $stock = (int) ($_POST['stock'] ?? 0);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));

    if (!$name || !$price) {
        $error = 'Product name and price are required.';
    } else {
        $upload = handleProductImageUpload('image');
        if (!$upload['success']) {
            $error = $upload['error'];
        } else {
            $imageFilename = $upload['filename'] ?: 'no-image.png';
            $stmt = $pdo->prepare("INSERT INTO products (category_id, name, slug, description, price, discount_price, stock, image)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$categoryId ?: null, $name, $slug, $description, $price, $discountPrice, $stock, $imageFilename]);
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
<title>Add Product - Smart Touch</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
  <?php include 'sidebar.php'; ?>

  <div class="admin-content">
    <h1>Add New Product</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-card" style="max-width:600px; margin:0;">
      <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" required value="<?= h($_POST['name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Product Image</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
        <small style="color:#777;">JPG, PNG, WEBP or GIF — max 5MB. Optional; a placeholder is used if omitted.</small>
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category_id">
          <option value="">-- Select Category --</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>"><?= h($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4"><?= h($_POST['description'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Price (Rs.)</label>
        <input type="number" step="0.01" name="price" required value="<?= h($_POST['price'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Discount Price (Rs.) — optional</label>
        <input type="number" step="0.01" name="discount_price" value="<?= h($_POST['discount_price'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Stock Quantity</label>
        <input type="number" name="stock" required value="<?= h($_POST['stock'] ?? '') ?>">
      </div>
      <button type="submit" class="btn btn-block">Save Product</button>
    </form>
  </div>
</div>
</body>
</html>
