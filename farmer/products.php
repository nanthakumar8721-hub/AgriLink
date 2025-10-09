<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('farmer');

$pdo = get_pdo();
ensure_upload_dir();

// Handle create/update/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) { set_flash('danger', 'Invalid request.'); redirect('farmer/products.php'); }
	$action = $_POST['action'] ?? '';
	if ($action === 'create' || $action === 'update') {
		$name = trim($_POST['name'] ?? '');
		$description = trim($_POST['description'] ?? '');
		$price = (float)($_POST['price'] ?? 0);
		$quantity = (int)($_POST['quantity'] ?? 0);
		$quantity_unit = $_POST['quantity_unit'] ?? 'kg';
		$harvest_date = $_POST['harvest_date'] ?? '';
		$category_id = (int)($_POST['category_id'] ?? 0);
		$image_path = null;
		$video_path = null;

		// Image file upload
		if (!empty($_FILES['image']['name'])) {
			$ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
			$allowed = ['jpg','jpeg','png','webp'];
			if (!in_array($ext, $allowed, true)) {
				set_flash('danger', 'Invalid image format.');
				redirect('farmer/products.php');
			}
			$filename = 'p_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
			$dest = UPLOAD_DIR . '/' . $filename;

			// Move uploaded file temporarily
			$temp_path = UPLOAD_DIR . '/temp_' . $filename;
			if (!move_uploaded_file($_FILES['image']['tmp_name'], $temp_path)) {
				set_flash('danger', 'Failed to upload image.');
				redirect('farmer/products.php');
			}

			// Resize image to standard dimensions
			if (function_exists('imagecreatefromjpeg') && !resize_image($temp_path, $dest, 800, 600)) {
				// If resizing fails, use original
				rename($temp_path, $dest);
			} elseif (!function_exists('imagecreatefromjpeg')) {
				// GD not available, use original
				rename($temp_path, $dest);
			} else {
				// Remove temp file after successful resize
				unlink($temp_path);
			}

			$image_path = $filename;
		}

		// Video file upload
		if (!empty($_FILES['video']['name'])) {
			$ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
			$allowed_video = ['mp4','mov','avi','webm','m4v'];
			if (!in_array($ext, $allowed_video, true)) {
				set_flash('danger', 'Invalid video format. Allowed: MP4, MOV, AVI, WebM, M4V');
				redirect('farmer/products.php');
			}
			// Check file size (max 50MB)
			if ($_FILES['video']['size'] > 50 * 1024 * 1024) {
				set_flash('danger', 'Video file too large. Maximum size: 50MB');
				redirect('farmer/products.php');
			}
			$video_filename = 'v_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
			$video_dest = UPLOAD_DIR . '/' . $video_filename;

			if (!move_uploaded_file($_FILES['video']['tmp_name'], $video_dest)) {
				set_flash('danger', 'Failed to upload video.');
				redirect('farmer/products.php');
			}

			$video_path = $video_filename;
		}

		if ($action === 'create') {
			// Validate user exists and is a farmer
			$user = current_user();
			if (!$user || $user['role'] !== 'farmer') {
				set_flash('danger', 'Invalid user session. Please login again.');
				redirect('login.php');
			}
			
			// Verify user exists in database
			$stmt = $pdo->prepare('SELECT id, role FROM users WHERE id = ? AND role = ?');
			$stmt->execute([$user['id'], 'farmer']);
			$db_user = $stmt->fetch();
			
			if (!$db_user) {
				set_flash('danger', 'User account not found. Please login again.');
				logout_user();
				redirect('login.php');
			}
			
			try {
				$stmt = $pdo->prepare('INSERT INTO products (farmer_id, name, description, category_id, price, quantity, quantity_unit, harvest_date, image_path, video_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
				$stmt->execute([$user['id'], $name, $description, $category_id, $price, $quantity, $quantity_unit, $harvest_date, $image_path, $video_path]);
				set_flash('success', 'Product added successfully.');
			} catch (PDOException $e) {
				// Log the error for debugging
				error_log('Product creation failed: ' . $e->getMessage());
				set_flash('danger', 'Failed to add product. Please try again.');
			}
		} else {
			// Validate user for update operation
			$user = current_user();
			if (!$user || $user['role'] !== 'farmer') {
				set_flash('danger', 'Invalid user session. Please login again.');
				redirect('login.php');
			}
			
			// Verify user exists in database
			$stmt = $pdo->prepare('SELECT id, role FROM users WHERE id = ? AND role = ?');
			$stmt->execute([$user['id'], 'farmer']);
			$db_user = $stmt->fetch();
			
			if (!$db_user) {
				set_flash('danger', 'User account not found. Please login again.');
				logout_user();
				redirect('login.php');
			}
			
			$id = (int)($_POST['id'] ?? 0);
			try {
				if ($image_path && $video_path) {
					$stmt = $pdo->prepare('UPDATE products SET name=?, description=?, category_id=?, price=?, quantity=?, quantity_unit=?, harvest_date=?, image_path=?, video_path=? WHERE id=? AND farmer_id=?');
					$stmt->execute([$name, $description, $category_id, $price, $quantity, $quantity_unit, $harvest_date, $image_path, $video_path, $id, $user['id']]);
				} elseif ($image_path) {
					$stmt = $pdo->prepare('UPDATE products SET name=?, description=?, category_id=?, price=?, quantity=?, quantity_unit=?, harvest_date=?, image_path=? WHERE id=? AND farmer_id=?');
					$stmt->execute([$name, $description, $category_id, $price, $quantity, $quantity_unit, $harvest_date, $image_path, $id, $user['id']]);
				} elseif ($video_path) {
					$stmt = $pdo->prepare('UPDATE products SET name=?, description=?, category_id=?, price=?, quantity=?, quantity_unit=?, harvest_date=?, video_path=? WHERE id=? AND farmer_id=?');
					$stmt->execute([$name, $description, $category_id, $price, $quantity, $quantity_unit, $harvest_date, $video_path, $id, $user['id']]);
				} else {
					$stmt = $pdo->prepare('UPDATE products SET name=?, description=?, category_id=?, price=?, quantity=?, quantity_unit=?, harvest_date=? WHERE id=? AND farmer_id=?');
					$stmt->execute([$name, $description, $category_id, $price, $quantity, $quantity_unit, $harvest_date, $id, $user['id']]);
				}
				set_flash('success', 'Product updated successfully.');
			} catch (PDOException $e) {
				// Log the error for debugging
				error_log('Product update failed: ' . $e->getMessage());
				set_flash('danger', 'Failed to update product. Please try again.');
			}
		}
		redirect('farmer/products.php');
	}
	if ($action === 'delete') {
		// Validate user for delete operation
		$user = current_user();
		if (!$user || $user['role'] !== 'farmer') {
			set_flash('danger', 'Invalid user session. Please login again.');
			redirect('login.php');
		}
		
		// Verify user exists in database
		$stmt = $pdo->prepare('SELECT id, role FROM users WHERE id = ? AND role = ?');
		$stmt->execute([$user['id'], 'farmer']);
		$db_user = $stmt->fetch();
		
		if (!$db_user) {
			set_flash('danger', 'User account not found. Please login again.');
			logout_user();
			redirect('login.php');
		}
		
		$id = (int)($_POST['id'] ?? 0);
		try {
			$stmt = $pdo->prepare('DELETE FROM products WHERE id=? AND farmer_id=?');
			$stmt->execute([$id, $user['id']]);
			set_flash('success', 'Product deleted successfully.');
		} catch (PDOException $e) {
			// Log the error for debugging
			error_log('Product deletion failed: ' . $e->getMessage());
			set_flash('danger', 'Failed to delete product. Please try again.');
		}
		redirect('farmer/products.php');
	}
}

// Validate user session before fetching products
$user = current_user();
if (!$user || $user['role'] !== 'farmer') {
	set_flash('danger', 'Invalid user session. Please login again.');
	redirect('login.php');
}

// Verify user exists in database
$stmt = $pdo->prepare('SELECT id, role FROM users WHERE id = ? AND role = ?');
$stmt->execute([$user['id'], 'farmer']);
$db_user = $stmt->fetch();

if (!$db_user) {
	set_flash('danger', 'User account not found. Please login again.');
	logout_user();
	redirect('login.php');
}

// Fetch categories for dropdown
$stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
$categories = $stmt->fetchAll();

// Fetch products for current farmer with category information
$stmt = $pdo->prepare('SELECT p.*, c.name as category_name, c.icon as category_icon FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.farmer_id = ? ORDER BY p.created_at DESC');
$stmt->execute([$user['id']]);
$products = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<!-- Farmer Module Background -->
<div class="farmer-module-bg module-bg-loading"></div>

<!-- Farmer Module Content -->
<div class="farmer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card">
				<div class="page-header">
					<h3>🌾 Product Management</h3>
					<p style="margin: 0; font-size: 1rem; color: var(--muted); text-align: center;">Manage your agricultural products and inventory</p>
				</div>

				<!-- Product Management Tabs -->
				<div class="product-tabs">
					<div class="tab-buttons">
						<button class="tab-btn active" onclick="switchTab('products')">📦 My Products</button>
						<button class="tab-btn" onclick="switchTab('add-product')">➕ Add New Product</button>
					</div>

					<!-- Products Tab -->
					<div id="products-tab" class="tab-content active">
						<?php if (count($products) > 0) { ?>
							<div class="tab-header">
								<h4 style="color: var(--accent); margin: 0; font-size: 1.3rem;">📦 Your Products</h4>
								<span class="product-count"><?php echo count($products); ?> product<?php echo count($products) > 1 ? 's' : ''; ?></span>
							</div>
							<div class="products-grid">
								<?php foreach ($products as $p) { ?>
									<div class="product-card">
										<a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/farmer/product-details.php?id=<?php echo e($p['id']); ?>" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">
											<div class="product-image">
												<?php if ($p['image_path']) { ?>
													<img src="<?php echo e(UPLOAD_URL . '/' . $p['image_path']); ?>" alt="<?php echo e($p['name']); ?>">
												<?php } else { ?>
													<div style="width: 100%; height: 250px; background: rgba(241, 245, 249, 0.1); display: flex; align-items: center; justify-content: center; border-radius: 12px 12px 0 0; border: 1px solid rgba(34, 197, 94, 0.1);">
														<span style="color: var(--muted);">📷 No Image</span>
													</div>
												<?php } ?>
											</div>
											<div style="padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column;">
												<h4><?php echo e($p['name']); ?></h4>
												<?php if ($p['category_name']) { ?>
													<p><?php echo e($p['category_icon']); ?> <?php echo e($p['category_name']); ?></p>
												<?php } ?>
												<p>💰 Price: ₹<?php echo e(number_format($p['price'],2)); ?> (per <?php echo e($p['quantity_unit'] ?? 'kg'); ?>)</p>
												<p>📦 Quantity: <?php echo e($p['quantity']); ?> <?php echo e($p['quantity_unit'] ?? 'kg'); ?></p>
												<p>📅 Harvest: <?php echo e($p['harvest_date']); ?></p>
												<div style="margin-top: auto; text-align: center; padding-top: 1rem;">
													<span style="color: var(--accent); font-size: 0.9rem;">👆 Click to view orders & manage</span>
												</div>
											</div>
										</a>
									</div>
								<?php } ?>
							</div>
						<?php } else { ?>
							<div class="empty-products">
								<div class="empty-icon">🌾</div>
								<h4 style="color: var(--accent); margin-bottom: 1rem;">No Products Yet</h4>
								<p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">Start by adding your first product to showcase your agricultural goods!</p>
								<button class="btn" onclick="switchTab('add-product')">➕ Add Your First Product</button>
							</div>
						<?php } ?>
					</div>

					<!-- Add Product Tab -->
					<div id="add-product-tab" class="tab-content">
						<div class="add-product-dashboard">
							<div class="dashboard-header">
								<h4 style="color: var(--accent); margin: 0; font-size: 1.5rem;">📝 Add New Product</h4>
								<p style="margin: 0.5rem 0 0 0; color: var(--muted); font-size: 0.95rem;">Create a new product listing for your agricultural goods</p>
							</div>

							<div class="dashboard-content">
								<form method="post" enctype="multipart/form-data" class="product-form">
									<?php echo csrf_input(); ?>
									<input type="hidden" name="action" value="create">

									<div class="form-grid">
										<div class="form-section">
											<h5 style="color: var(--accent); margin-bottom: 1rem;">📋 Basic Information</h5>
											<div class="form-group">
												<label for="name">Product Name *</label>
												<input type="text" name="name" id="name" required placeholder="Enter product name">
											</div>
											<div class="form-group">
												<label for="description">Product Description</label>
												<textarea name="description" id="description" rows="4" placeholder="Describe your product (quality, origin, farming methods, etc.)" style="resize: vertical; min-height: 100px;"></textarea>
											</div>
											<div class="form-group">
												<label for="category_id">Category *</label>
												<select name="category_id" id="category_id" required>
													<option value="">Select a category</option>
													<?php foreach ($categories as $cat) { ?>
														<option value="<?php echo e($cat['id']); ?>"><?php echo e($cat['icon']); ?> <?php echo e($cat['name']); ?></option>
													<?php } ?>
												</select>
											</div>
										</div>

										<div class="form-section">
											<h5 style="color: var(--accent); margin-bottom: 1rem;">💰 Pricing & Quantity</h5>
											<div class="form-group">
												<label for="price">Price (₹) *</label>
												<input type="number" name="price" id="price" step="0.01" min="0" required placeholder="0.00">
											</div>
											<div class="form-row">
												<div class="form-group">
													<label for="quantity">Quantity *</label>
													<input type="number" name="quantity" id="quantity" min="1" required placeholder="1">
												</div>
												<div class="form-group">
													<label for="quantity_unit">Unit *</label>
													<select name="quantity_unit" id="quantity_unit" required>
														<option value="kg">Kilograms (kg)</option>
														<option value="g">Grams (g)</option>
														<option value="ml">Milliliters (ml)</option>
														<option value="l">Liters (l)</option>
														<option value="pieces">Pieces</option>
														<option value="dozen">Dozen</option>
														<option value="bundle">Bundle</option>
													</select>
												</div>
											</div>
											<div class="form-group">
												<label for="harvest_date">Harvest Date *</label>
												<input type="date" name="harvest_date" id="harvest_date" required>
											</div>
										</div>

										<div class="form-section">
											<h5 style="color: var(--accent); margin-bottom: 1rem;">📸 Media</h5>
											<div class="form-group">
												<label for="image">Product Image</label>
												<input type="file" name="image" id="image" accept="image/*">
												<small style="color: var(--muted); font-size: 0.8rem;">Upload a high-quality image of your product (JPG, PNG, WebP)</small>
											</div>
											<div class="form-group">
												<label for="video">Product Video (Optional)</label>
												<input type="file" name="video" id="video" accept="video/*">
												<small style="color: var(--muted); font-size: 0.8rem;">Upload a video to showcase your product. Max size: 50MB. Supported formats: MP4, MOV, AVI, WebM, M4V</small>
											</div>
										</div>
									</div>

									<div class="form-actions">
										<button type="button" class="btn btn-secondary" onclick="switchTab('products')">← Back to Products</button>
										<button class="btn" type="submit">➕ Add Product</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
function switchTab(tabName) {
	// Hide all tab contents
	const tabContents = document.querySelectorAll('.tab-content');
	tabContents.forEach(content => {
		content.classList.remove('active');
	});

	// Remove active class from all tab buttons
	const tabButtons = document.querySelectorAll('.tab-btn');
	tabButtons.forEach(button => {
		button.classList.remove('active');
	});

	// Show selected tab content
	const selectedTab = document.getElementById(tabName + '-tab');
	if (selectedTab) {
		selectedTab.classList.add('active');
	}

	// Add active class to selected tab button
	const selectedButton = document.querySelector(`[onclick="switchTab('${tabName}')"]`);
	if (selectedButton) {
		selectedButton.classList.add('active');
	}

	// Update URL hash for bookmarking
	window.location.hash = tabName;
}

// Check URL hash on page load
document.addEventListener('DOMContentLoaded', function() {
	const hash = window.location.hash.replace('#', '');
	if (hash && (hash === 'products' || hash === 'add-product')) {
		switchTab(hash);
	}
});

// Handle browser back/forward buttons
window.addEventListener('hashchange', function() {
	const hash = window.location.hash.replace('#', '');
	if (hash && (hash === 'products' || hash === 'add-product')) {
		switchTab(hash);
	}
});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>


