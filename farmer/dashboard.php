<?php
require_once __DIR__ . '/../config/auth.php';
require_role('farmer');
include __DIR__ . '/../partials/header.php';
?>
<!-- Farmer Module Background -->
<div class="farmer-module-bg module-bg-loading"></div>

<!-- Farmer Module Content -->
<div class="farmer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card">
				<h3>🌾 Farmer Dashboard</h3>
				<p>Manage your products and orders with ease.</p>
				<div class="btn-container">
					<a class="btn" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/farmer/products.php">📦 Manage Products</a>
					<a class="btn btn-secondary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/farmer/orders.php">📋 View Orders</a>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>


