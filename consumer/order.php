<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_login(); // Allow both consumers and farmers to place orders

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
	set_flash('danger', 'Invalid request.');
	redirect('/consumer/browse.php');
}

$pdo = get_pdo();

$productId = (int)($_POST['product_id'] ?? 0);
$quantity = max(1, (int)($_POST['quantity'] ?? 1));

$stmt = $pdo->prepare('SELECT * FROM products WHERE id=?');
$stmt->execute([$productId]);
$product = $stmt->fetch();
if (!$product) {
	set_flash('danger', 'Product not found.');
	redirect('/consumer/browse.php');
}

if ($quantity > (int)$product['quantity']) {
	set_flash('warning', 'Requested quantity exceeds stock.');
	redirect('/consumer/browse.php');
}

$total = $quantity * (float)$product['price'];

$pdo->beginTransaction();
try {
	// create order
	$stmt = $pdo->prepare('INSERT INTO orders (consumer_id, product_id, farmer_id, quantity, total_price) VALUES (?, ?, ?, ?, ?)');
	$stmt->execute([current_user()['id'], $product['id'], $product['farmer_id'], $quantity, $total]);
	$orderId = (int)$pdo->lastInsertId();
	// reduce stock
	$stmt = $pdo->prepare('UPDATE products SET quantity = quantity - ? WHERE id=?');
	$stmt->execute([$quantity, $product['id']]);
	// notify farmer
	create_notification((int)$product['farmer_id'], 'New order #' . $orderId . ' for ' . $product['name'], $orderId);
	$pdo->commit();
	set_flash('success', 'Order placed successfully.');
} catch (Exception $e) {
	$pdo->rollBack();
	set_flash('danger', 'Failed to place order.');
}

$user = current_user();
$redirectPath = $user['role'] === 'farmer' ? '/farmer/orders.php' : '/consumer/orders.php';
redirect($redirectPath);


