<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'login_required']);
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);

$stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$productId]);
if (!$stmt->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Product not found.']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM wishlist_items WHERE user_id = ? AND product_id = ?");
$stmt->execute([currentUserId(), $productId]);
$existing = $stmt->fetch();

if ($existing) {
    $stmt = $pdo->prepare("DELETE FROM wishlist_items WHERE id = ?");
    $stmt->execute([$existing['id']]);
    echo json_encode(['status' => 'removed']);
} else {
    $stmt = $pdo->prepare("INSERT INTO wishlist_items (user_id, product_id) VALUES (?, ?)");
    $stmt->execute([currentUserId(), $productId]);
    echo json_encode(['status' => 'added']);
}
