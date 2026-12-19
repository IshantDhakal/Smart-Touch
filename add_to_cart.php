<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'login_required']);
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));

$stmt = $pdo->prepare("SELECT id, stock FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['status' => 'error', 'message' => 'Product not found.']);
    exit;
}

if ($product['stock'] < 1) {
    echo json_encode(['status' => 'error', 'message' => 'Out of stock.']);
    exit;
}

// Insert or update quantity
$stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity)
                        VALUES (:uid, :pid, :qty)
                        ON DUPLICATE KEY UPDATE quantity = quantity + :qty2");
$stmt->execute([
    ':uid' => currentUserId(),
    ':pid' => $productId,
    ':qty' => $quantity,
    ':qty2' => $quantity,
]);

echo json_encode(['status' => 'ok']);
