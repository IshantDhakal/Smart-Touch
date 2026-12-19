<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['count' => 0]);
    exit;
}

$stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) AS total FROM cart_items WHERE user_id = ?");
$stmt->execute([currentUserId()]);
$row = $stmt->fetch();

echo json_encode(['count' => (int) $row['total']]);
