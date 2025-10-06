<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('farmer');

$pdo = get_pdo();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	set_flash('warning', 'Invalid product.');
	redirect('products.php');
}

// Get product details
$stmt = $pdo->prepare('SELECT p.*, u.name as farmer_name FROM products p JOIN users u ON p.farmer_id=u.id WHERE p.id=? AND p.farmer_id=? LIMIT 1');
$stmt->execute([$id, current_user()['id']]);
$product = $stmt->fetch();

if (!$product) {
	set_flash('warning', 'Product not found.');
	redirect('products.php');
}

// Get all orders for this product
$stmt = $pdo->prepare('
	SELECT o.*, u.name as consumer_name, u.email as consumer_email, u.address as consumer_address, u.phone as consumer_phone
	FROM orders o
	JOIN users u ON o.consumer_id = u.id
	WHERE o.product_id = ?
	ORDER BY o.created_at DESC
');
$stmt->execute([$id]);
$orders = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<!-- Farmer Module Background -->
<div class="farmer-module-bg module-bg-loading"></div>

<!-- Farmer Module Content -->
<div class="farmer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card product-detail-card">
				<div class="product-detail-grid">
					<div class="product-image-section">
						<?php if (!empty($product['image_path'])) { ?>
							<div class="product-image-container">
								<img src="<?php echo e(UPLOAD_URL . '/' . $product['image_path']); ?>" alt="<?php echo e($product['name']); ?>">
							</div>
						<?php } else { ?>
							<div class="product-image-container no-image">
								<span>📷 No Image Available</span>
							</div>
						<?php } ?>
					</div>
					<div class="product-info-section">
						<h2 class="product-title"><?php echo e($product['name']); ?></h2>
						<div class="farmer-info">
							<p>👨‍🌾 By <strong><?php echo e($product['farmer_name']); ?></strong></p>
							<p class="harvest-date">📅 Harvest Date: <?php echo e($product['harvest_date']); ?></p>
							<p class="product-price">💰 ₹<?php echo e(number_format($product['price'], 2)); ?> (per kg)</p>
							<p class="stock-info">📦 Available Stock: <?php echo e((int)$product['quantity']); ?> kg</p>
						</div>
						<div class="product-actions" style="margin-top: 2rem; text-align: center;">
							<form method="post" action="products.php" onsubmit="return confirm('Are you sure you want to delete this product? This will also delete all related orders.');">
								<?php echo csrf_input(); ?>
								<input type="hidden" name="action" value="delete">
								<input type="hidden" name="id" value="<?php echo e($product['id']); ?>">
								<button class="btn btn-danger" type="submit">🗑️ Delete Product</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<!-- Orders Section -->
	<div class="grid">
		<div class="col-12">
			<div class="card orders-section">
				<h3>📋 Product Orders</h3>
				<p>View all orders for this product and consumer details.</p>
				
				<?php if (count($orders) > 0) { ?>
					<div class="orders-grid">
						<?php foreach ($orders as $order) { ?>
							<div class="order-card">
								<div class="order-header">
									<h4>🛒 Order #<?php echo e($order['id']); ?></h4>
									<span class="order-date">📅 <?php echo e(date('M d, Y', strtotime($order['created_at']))); ?></span>
								</div>
								
								<div class="order-details">
									<div class="consumer-info">
										<h5>👤 Consumer Information</h5>
										<p><strong>Name:</strong> <?php echo e($order['consumer_name']); ?></p>
										<p><strong>Email:</strong> <?php echo e($order['consumer_email']); ?></p>
										<p><strong>Address:</strong> <?php echo e($order['consumer_address']); ?></p>
										<p><strong>Phone:</strong> <?php echo e($order['consumer_phone']); ?></p>
									</div>
									
									<div class="order-info">
										<h5>📦 Order Details</h5>
										<p><strong>Quantity Ordered:</strong> <?php echo e($order['quantity']); ?> kg</p>
										<p><strong>Total Price:</strong> ₹<?php echo e(number_format($order['quantity'] * $product['price'], 2)); ?></p>
										<p><strong>Order Status:</strong> 
											<span class="status-<?php echo e($order['status']); ?>">
												<?php 
												switch($order['status']) {
													case 'pending': echo '⏳ Pending'; break;
													case 'confirmed': echo '✅ Confirmed'; break;
													case 'shipped': echo '🚚 Shipped'; break;
													case 'delivered': echo '📦 Delivered'; break;
													case 'cancelled': echo '❌ Cancelled'; break;
													default: echo '❓ Unknown'; break;
												}
												?>
											</span>
										</p>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
				<?php } else { ?>
					<div style="text-align: center; padding: 3rem 2rem; color: var(--muted);">
						<div style="font-size: 4rem; margin-bottom: 1rem;">📋</div>
						<h4 style="color: var(--accent); margin-bottom: 1rem;">No Orders Yet</h4>
						<p style="font-size: 1.1rem; line-height: 1.6;">This product hasn't received any orders yet. Keep promoting your product!</p>
					</div>
				<?php } ?>
				
				<div class="navigation-actions">
					<a class="btn btn-secondary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/farmer/products.php">← Back to My Products</a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
