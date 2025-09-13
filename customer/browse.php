<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('customer');

$pdo = get_pdo();

$q = trim($_GET['q'] ?? '');
if ($q) {
	$stmt = $pdo->prepare('SELECT p.*, u.name as farmer_name FROM products p JOIN users u ON p.farmer_id=u.id WHERE p.name LIKE ? ORDER BY p.created_at DESC');
	$stmt->execute(['%' . $q . '%']);
} else {
	$stmt = $pdo->query('SELECT p.*, u.name as farmer_name FROM products p JOIN users u ON p.farmer_id=u.id ORDER BY p.created_at DESC');
}
$products = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<!-- Customer Module Background -->
<div class="customer-module-bg module-bg-loading"></div>

<!-- Customer Module Content -->
<div class="customer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card">
				<h3>🛒 Browse Products</h3>
				<form method="get" style="margin-bottom:1rem;">
					<input type="text" name="q" placeholder="🔍 Search by product name..." value="<?php echo e($q); ?>">
					<button class="btn" type="submit">🔍 Search</button>
				</form>
				
				<div class="products-grid">
					<?php foreach ($products as $p) { ?>
						<div class="product-card" onclick="goToProductPage(<?php echo e($p['id']); ?>)" style="cursor: pointer;">
							<div class="product-image">
								<?php if ($p['image_path']) { ?>
									<img src="<?php echo e(UPLOAD_URL . '/' . $p['image_path']); ?>" alt="<?php echo e($p['name']); ?>">
								<?php } else { ?>
									<div style="width: 100%; height: 100%; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
										<span style="color: #94a3b8;">No Image</span>
									</div>
								<?php } ?>
							</div>
							<div class="content-area">
								<div>
									<h4><?php echo e($p['name']); ?></h4>
									<p>👨‍🌾 By <?php echo e($p['farmer_name']); ?> • 📅 Harvest: <?php echo e($p['harvest_date']); ?></p>
									<p class="price">💰 ₹<?php echo e(number_format($p['price'],2)); ?></p>
								</div>
								<p class="click-hint">Click to view details →</p>
							</div>
						</div>
					<?php } ?>
				</div>
				
				<?php if (count($products) === 0) { ?>
					<div style="text-align: center; padding: 2rem; color: var(--muted);">
						<p>No products found. Try a different search term!</p>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>

<script>
function goToProductPage(productId) {
	window.location.href = '<?php echo rtrim(e(BASE_URL), '/'); ?>/customer/product.php?id=' + productId;
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>


