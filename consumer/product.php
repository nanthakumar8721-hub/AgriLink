<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_login(); // Allow both consumers and farmers to view products

$pdo = get_pdo();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	set_flash('warning', 'Invalid product.');
	redirect('/consumer/browse.php');
}

$stmt = $pdo->prepare('SELECT p.*, u.name as farmer_name, c.name as category_name, c.icon as category_icon FROM products p JOIN users u ON p.farmer_id=u.id LEFT JOIN categories c ON p.category_id = c.id WHERE p.id=? LIMIT 1');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) {
	set_flash('warning', 'Product not found.');
	redirect('/consumer/browse.php');
}

include __DIR__ . '/../partials/header.php';
?>
<!-- Consumer Module Background -->
<div class="consumer-module-bg module-bg-loading"></div>

<!-- Consumer Module Content -->
<div class="consumer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card product-detail-card">
				<div class="product-detail-grid">
					<div class="product-image-section">
						<?php if (!empty($p['video_path'])) { ?>
							<div class="product-video-container">
								<video id="productVideo" class="product-video" controls preload="metadata" poster="<?php echo !empty($p['image_path']) ? e(UPLOAD_URL . '/' . $p['image_path']) : ''; ?>">
									<source src="<?php echo e(UPLOAD_URL . '/' . $p['video_path']); ?>" type="video/mp4">
									Your browser does not support the video tag.
								</video>
							</div>
						<?php } elseif (!empty($p['image_path'])) { ?>
							<div class="product-image-container">
								<img src="<?php echo e(UPLOAD_URL . '/' . $p['image_path']); ?>" alt="<?php echo e($p['name']); ?>">
							</div>
						<?php } else { ?>
							<div class="product-image-container no-image">
								<span>📷 No Image Available</span>
							</div>
						<?php } ?>
					</div>
					<div class="product-info-section">
						<h2 class="product-title"><?php echo e($p['name']); ?></h2>
						<?php if (!empty($p['description'])) { ?>
							<div class="product-description" style="margin: 1rem 0; padding: 1rem; background: rgba(34, 197, 94, 0.05); border-radius: 8px; border-left: 4px solid var(--accent);">
								<p style="color: var(--text); margin: 0; line-height: 1.6; font-size: 1rem;"><?php echo e($p['description']); ?></p>
							</div>
						<?php } ?>
						<div class="farmer-info">
							<?php if ($p['category_name']) { ?>
								<p class="category-info" style="color: var(--accent); font-weight: 600; font-size: 1.1rem; margin-bottom: 1rem;">
									<?php echo e($p['category_icon']); ?> <?php echo e($p['category_name']); ?>
								</p>
							<?php } ?>
							<p>👨‍🌾 By <strong><?php echo e($p['farmer_name']); ?></strong></p>
							<p class="harvest-date">📅 Harvest Date: <?php echo e($p['harvest_date']); ?></p>
							<p class="product-price">💰 ₹<?php echo e(number_format($p['price'], 2)); ?> (per <?php echo e($p['quantity_unit'] ?? 'kg'); ?>)</p>
							<p class="stock-info">📦 Available Stock: <?php echo e((int)$p['quantity']); ?> <?php echo e($p['quantity_unit'] ?? 'kg'); ?></p>
							
							<?php if ((int)$p['quantity'] > 0) { ?>
								<form method="post" action="<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/order.php" class="order-form">
									<?php echo csrf_input(); ?>
									<input type="hidden" name="product_id" value="<?php echo e($p['id']); ?>">
									<div class="quantity-input">
										<label for="qty">📦 Quantity (<?php echo e($p['quantity_unit'] ?? 'kg'); ?>):</label>
										<input id="qty" type="number" name="quantity" min="0.1" max="<?php echo e($p['quantity']); ?>" value="1" step="0.1">
									</div>
									<div class="form-actions">
										<button class="btn order-btn" type="submit">🛒 Order Now</button>
									</div>
								</form>
							<?php } else { ?>
								<div class="out-of-stock">
									<p class="flash warning">⚠️ Out of Stock</p>
								</div>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>


