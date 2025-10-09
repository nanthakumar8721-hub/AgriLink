<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_login(); // Allow both consumers and farmers

$pdo = get_pdo();

// Fetch categories for filter dropdown
$stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
$categories = $stmt->fetchAll();

$q = trim($_GET['q'] ?? '');
$category_filter = (int)($_GET['category'] ?? 0);

// Build query based on filters
$where_conditions = [];
$params = [];

// If user is a farmer, exclude their own products
$user = current_user();
if ($user && $user['role'] === 'farmer') {
	$where_conditions[] = 'p.farmer_id != ?';
	$params[] = $user['id'];
}

if ($q) {
	$where_conditions[] = 'p.name LIKE ?';
	$params[] = '%' . $q . '%';
}

if ($category_filter > 0) {
	$where_conditions[] = 'p.category_id = ?';
	$params[] = $category_filter;
}

$where_clause = '';
if (!empty($where_conditions)) {
	$where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

$sql = 'SELECT p.*, u.name as farmer_name, c.name as category_name, c.icon as category_icon
        FROM products p
        JOIN users u ON p.farmer_id=u.id
        LEFT JOIN categories c ON p.category_id = c.id
        ' . $where_clause . '
        ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<!-- Consumer Module Background -->
<div class="consumer-module-bg module-bg-loading"></div>

<!-- Consumer Module Content -->
<div class="consumer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card">
				<h3>🛒 Marketplace</h3>
				<p><?php echo $user['role'] === 'farmer' ? 'Discover products from other farmers to get inspiration and market insights.' : 'Discover fresh products from local farmers.'; ?></p>
				<form method="get" style="margin-bottom:1rem;">
					<div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: end;">
						<div style="flex: 1; min-width: 200px;">
							<label for="q" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Search Products</label>
							<input type="text" name="q" id="q" placeholder="🔍 Search by product name..." value="<?php echo e($q); ?>">
						</div>
						<div style="min-width: 180px;">
							<label for="category" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Category</label>
							<select name="category" id="category">
								<option value="">All Categories</option>
								<?php foreach ($categories as $cat) { ?>
									<option value="<?php echo e($cat['id']); ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
										<?php echo e($cat['icon']); ?> <?php echo e($cat['name']); ?>
									</option>
								<?php } ?>
							</select>
						</div>
						<div>
							<button class="btn" type="submit">🔍 Filter</button>
							<?php if ($q || $category_filter) { ?>
								<a href="browse.php" class="btn" style="background: var(--muted); margin-left: 0.5rem;">Clear</a>
							<?php } ?>
						</div>
					</div>
				</form>
				
				<?php if ($category_filter || $q) { ?>
					<div style="margin-bottom: 1rem; padding: 0.75rem; background: rgba(34, 197, 94, 0.1); border-radius: 8px; color: var(--accent);">
						<strong>Filters Applied:</strong>
						<?php if ($q) { ?>
							Search: "<?php echo e($q); ?>"
						<?php } ?>
						<?php if ($category_filter) {
							$selected_cat = array_filter($categories, fn($c) => $c['id'] == $category_filter);
							$selected_cat = reset($selected_cat);
							if ($selected_cat) { ?>
								<?php echo $q ? ' | ' : ''; ?>Category: <?php echo e($selected_cat['icon']); ?> <?php echo e($selected_cat['name']); ?>
							<?php } ?>
						<?php } ?>
					</div>
				<?php } ?>
				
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
									<?php if (!empty($p['description'])) { ?>
										<p style="color: var(--text); font-size: 0.9rem; margin: 0.5rem 0; line-height: 1.4;"><?php echo e(substr($p['description'], 0, 80) . (strlen($p['description']) > 80 ? '...' : '')); ?></p>
									<?php } ?>
									<?php if ($p['category_name']) { ?>
										<p style="color: var(--accent); font-weight: 500; margin-bottom: 0.5rem;"><?php echo e($p['category_icon']); ?> <?php echo e($p['category_name']); ?></p>
									<?php } ?>
									<p>👨‍🌾 By <?php echo e($p['farmer_name']); ?> • 📅 Harvest: <?php echo e($p['harvest_date']); ?></p>
									<p class="price">💰 ₹<?php echo e(number_format($p['price'],2)); ?> (per kg)</p>
								</div>
								<p class="click-hint">Click to view details →</p>
							</div>
						</div>
					<?php } ?>
				</div>
				
				<?php if (count($products) === 0) { ?>
					<div style="text-align: center; padding: 2rem; color: var(--muted);">
						<?php if ($q || $category_filter) { ?>
							<div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
							<h4 style="color: var(--accent); margin-bottom: 1rem;">No Products Found</h4>
							<p>No products match your current filters. Try adjusting your search or category selection.</p>
							<a href="browse.php" class="btn" style="margin-top: 1rem;"><?php echo $user['role'] === 'farmer' ? 'View All Marketplace Products' : 'View All Products'; ?></a>
						<?php } else { ?>
							<div style="font-size: 3rem; margin-bottom: 1rem;">🌾</div>
							<h4 style="color: var(--accent); margin-bottom: 1rem;">No Products Available</h4>
							<p>There are currently no products listed. Check back later!</p>
						<?php } ?>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>

<script>
function goToProductPage(productId) {
	window.location.href = '<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/product.php?id=' + productId;
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>


