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
		$price = (float)($_POST['price'] ?? 0);
		$quantity = (int)($_POST['quantity'] ?? 0);
		$harvest_date = $_POST['harvest_date'] ?? '';
		$category_id = (int)($_POST['category_id'] ?? 0);
		$image_path = null;
		// File upload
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
				$stmt = $pdo->prepare('INSERT INTO products (farmer_id, name, category_id, price, quantity, harvest_date, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)');
				$stmt->execute([$user['id'], $name, $category_id, $price, $quantity, $harvest_date, $image_path]);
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
				if ($image_path) {
					$stmt = $pdo->prepare('UPDATE products SET name=?, category_id=?, price=?, quantity=?, harvest_date=?, image_path=? WHERE id=? AND farmer_id=?');
					$stmt->execute([$name, $category_id, $price, $quantity, $harvest_date, $image_path, $id, $user['id']]);
				} else {
					$stmt = $pdo->prepare('UPDATE products SET name=?, category_id=?, price=?, quantity=?, harvest_date=? WHERE id=? AND farmer_id=?');
					$stmt->execute([$name, $category_id, $price, $quantity, $harvest_date, $id, $user['id']]);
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
					<h3>🌾 My Products</h3>
					<button class="btn new-product-btn" onclick="toggleSection('new-product-form')">➕ Add New Product</button>
				</div>
				<p style="text-align: center; margin-bottom: 2rem; font-size: 1.1rem; color: var(--muted);">Manage your agricultural products and inventory.</p>
				
				<div id="new-product-form" class="toggle-section" style="display: none;">
					<h4 style="color: var(--accent); margin-bottom: 1.5rem; text-align: center;">📝 Add New Product</h4>
					<form method="post" enctype="multipart/form-data">
						<?php echo csrf_input(); ?>
						<input type="hidden" name="action" value="create">
						<label for="name">Product Name</label>
						<input type="text" name="name" id="name" required placeholder="Enter product name">
						<label for="category_id">Category</label>
						<select name="category_id" id="category_id" required>
							<option value="">Select a category</option>
							<?php foreach ($categories as $cat) { ?>
								<option value="<?php echo e($cat['id']); ?>"><?php echo e($cat['icon']); ?> <?php echo e($cat['name']); ?></option>
							<?php } ?>
						</select>
						<label for="price">Price (₹)</label>
						<input type="number" name="price" id="price" step="0.01" min="0" required placeholder="0.00">
						<label for="quantity">Quantity</label>
						<input type="number" name="quantity" id="quantity" min="1" required placeholder="1">
						<label for="harvest_date">Harvest Date</label>
						<input type="date" name="harvest_date" id="harvest_date" required>
						<label for="image">Product Image</label>
						<input type="file" name="image" id="image" accept="image/*">
						<button class="btn" type="submit">➕ Add Product</button>
					</form>
				</div>
				
				<?php if (count($products) > 0) { ?>
					<h4 style="text-align: center; color: var(--accent); margin: 3rem 0 1rem 0; font-size: 1.5rem;">📦 Your Products</h4>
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
										<p>💰 Price: ₹<?php echo e(number_format($p['price'],2)); ?> (per kg)</p>
										<p>📦 Quantity: <?php echo e($p['quantity']); ?> units</p>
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
					<div style="text-align: center; padding: 3rem 2rem; color: var(--muted);">
						<div style="font-size: 4rem; margin-bottom: 1rem;">🌾</div>
						<h4 style="color: var(--accent); margin-bottom: 1rem;">No Products Yet</h4>
						<p style="font-size: 1.1rem; line-height: 1.6;">Start by adding your first product to showcase your agricultural goods!</p>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>


