<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? h($pageTitle) . ' - Smart Touch' : 'Smart Touch - Online Marketplace' ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<script>
  window.SMARTTOUCH_BASE_URL = <?= json_encode(rtrim(dirname($_SERVER['SCRIPT_NAME']), '/')) ?>;
</script>
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a href="index.php" class="logo">Smart<span>Touch</span></a>

    <form class="search-bar" action="index.php" method="GET">
      <input type="text" name="q" placeholder="Search products..." value="<?= h($_GET['q'] ?? '') ?>">
      <button type="submit">Search</button>
    </form>

    <nav class="header-nav">
      <?php if (isLoggedIn()): ?>
        <a href="wishlist.php">Wishlist <span id="wishlist-count" style=" display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 22px;
  height: 22px;
  background: #90caf9;
  color: #0d3c78;
  border-radius: 50%;
  padding: 0 6px;
  font-size: 14px;
  font-weight: 800;
  line-height: 1;
  margin-left: 4px;"><?php endif; ?></span></a>
      
      <a href="cart.php">Cart<?php if (isLoggedIn()): ?> <span id="cart-count"></span><?php endif; ?></a>
      <?php if (isLoggedIn()): ?>
        <span class="hello">Hi, <?= h($_SESSION['full_name']) ?></span>
        <?php if (isAdmin()): ?>
          <a href="admin/dashboard.php">Admin</a>
        <?php endif; ?>
        <a href="orders.php">My Orders</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>

  <nav class="category-nav">
    <div class="container">
      <a href="index.php">All Products</a>
      <?php
        require_once __DIR__ . '/db.php';
        $cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
        foreach ($cats as $c):
      ?>
        <a href="index.php?category=<?= $c['id'] ?>"><?= h($c['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </nav>
</header>

<main class="container page-content">
