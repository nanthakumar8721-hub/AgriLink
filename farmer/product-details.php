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
						<?php if (!empty($product['video_path'])) { ?>
							<div class="product-video-container">
								<video id="productVideo" class="product-video" controls preload="metadata" poster="<?php echo !empty($product['image_path']) ? e(UPLOAD_URL . '/' . $product['image_path']) : ''; ?>">
									<source src="<?php echo e(UPLOAD_URL . '/' . $product['video_path']); ?>" type="video/mp4">
									Your browser does not support the video tag.
								</video>
							</div>
						<?php } elseif (!empty($product['image_path'])) { ?>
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
						<?php if (!empty($product['description'])) { ?>
							<p style="color: var(--text); margin: 1rem 0; line-height: 1.6;"><?php echo e($product['description']); ?></p>
						<?php } ?>
						<div class="farmer-info">
							<p>👨‍🌾 By <strong><?php echo e($product['farmer_name']); ?></strong></p>
							<p class="harvest-date">📅 Harvest Date: <?php echo e($product['harvest_date']); ?></p>
							<p class="product-price">💰 ₹<?php echo e(number_format($product['price'], 2)); ?> (per <?php echo e($product['quantity_unit'] ?? 'kg'); ?>)</p>
							<p class="stock-info">📦 Available Stock: <?php echo e((int)$product['quantity']); ?> <?php echo e($product['quantity_unit'] ?? 'kg'); ?></p>
						</div>
						<div class="product-actions" style="margin-top: 2rem; text-align: center;">
							<button class="btn" onclick="toggleSection('edit-product-form')" style="margin-right: 1rem;">✏️ Edit Product</button>
							<form method="post" action="products.php" onsubmit="return confirm('Are you sure you want to delete this product? This will also delete all related orders.');" style="display: inline;">
								<?php echo csrf_input(); ?>
								<input type="hidden" name="action" value="delete">
								<input type="hidden" name="id" value="<?php echo e($product['id']); ?>">
								<button class="btn btn-danger" type="submit">🗑️ Delete Product</button>
							</form>
						</div>
					</div>
				</div>
			</div>

			<!-- Edit Product Form -->
			<div id="edit-product-form" class="toggle-section" style="display: none; margin-top: 2rem;">
				<h4 style="color: var(--accent); margin-bottom: 1.5rem; text-align: center;">✏️ Edit Product</h4>
				<form method="post" action="products.php" enctype="multipart/form-data">
					<?php echo csrf_input(); ?>
					<input type="hidden" name="action" value="update">
					<input type="hidden" name="id" value="<?php echo e($product['id']); ?>">
					<label for="edit_name">Product Name</label>
					<input type="text" name="name" id="edit_name" required placeholder="Enter product name" value="<?php echo e($product['name']); ?>">
					<label for="edit_description">Product Description</label>
					<textarea name="description" id="edit_description" rows="3" placeholder="Describe your product (quality, origin, farming methods, etc.)" style="resize: vertical; min-height: 80px;"><?php echo e($product['description'] ?? ''); ?></textarea>
					<label for="edit_category_id">Category</label>
					<select name="category_id" id="edit_category_id" required>
						<option value="">Select a category</option>
						<?php
						$cat_stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
						$edit_categories = $cat_stmt->fetchAll();
						foreach ($edit_categories as $cat) {
							$selected = ($cat['id'] == $product['category_id']) ? 'selected' : '';
							echo "<option value='" . e($cat['id']) . "' $selected>" . e($cat['icon']) . " " . e($cat['name']) . "</option>";
						}
						?>
					</select>
					<label for="edit_price">Price (₹)</label>
					<input type="number" name="price" id="edit_price" step="0.01" min="0" required placeholder="0.00" value="<?php echo e($product['price']); ?>">
					<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; align-items: end;">
						<div>
							<label for="edit_quantity">Quantity</label>
							<input type="number" name="quantity" id="edit_quantity" min="1" required placeholder="1" value="<?php echo e($product['quantity']); ?>">
						</div>
						<div>
							<label for="edit_quantity_unit">Unit</label>
							<select name="quantity_unit" id="edit_quantity_unit" required style="margin-top: 0.25rem;">
								<option value="kg" <?php echo ($product['quantity_unit'] ?? 'kg') === 'kg' ? 'selected' : ''; ?>>Kilograms (kg)</option>
								<option value="g" <?php echo ($product['quantity_unit'] ?? 'kg') === 'g' ? 'selected' : ''; ?>>Grams (g)</option>
								<option value="ml" <?php echo ($product['quantity_unit'] ?? 'kg') === 'ml' ? 'selected' : ''; ?>>Milliliters (ml)</option>
								<option value="l" <?php echo ($product['quantity_unit'] ?? 'kg') === 'l' ? 'selected' : ''; ?>>Liters (l)</option>
								<option value="pieces" <?php echo ($product['quantity_unit'] ?? 'kg') === 'pieces' ? 'selected' : ''; ?>>Pieces</option>
								<option value="dozen" <?php echo ($product['quantity_unit'] ?? 'kg') === 'dozen' ? 'selected' : ''; ?>>Dozen</option>
								<option value="bundle" <?php echo ($product['quantity_unit'] ?? 'kg') === 'bundle' ? 'selected' : ''; ?>>Bundle</option>
							</select>
						</div>
					</div>
					<label for="edit_harvest_date">Harvest Date</label>
					<input type="date" name="harvest_date" id="edit_harvest_date" required value="<?php echo e($product['harvest_date']); ?>">
					<label for="edit_image">Product Image (leave empty to keep current)</label>
					<input type="file" name="image" id="edit_image" accept="image/*">
					<label for="edit_video">Product Video (leave empty to keep current)</label>
					<input type="file" name="video" id="edit_video" accept="video/*">
					<small style="color: var(--muted); font-size: 0.85rem; margin-bottom: 1rem; display: block;">Upload a video to showcase your product. Max size: 50MB. Supported formats: MP4, MOV, AVI, WebM, M4V</small>
					<button class="btn" type="submit">💾 Update Product</button>
				</form>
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
					<!-- Professional Orders Table -->
					<div class="orders-table-container">
						<div class="orders-table-header">
							<h4>📋 All Orders for "<?php echo e($product['name']); ?>"</h4>
							<p class="orders-count">Total Orders: <strong><?php echo count($orders); ?></strong></p>
						</div>

						<div class="orders-table-wrapper">
							<table class="orders-table">
								<thead>
									<tr>
										<th>Order #</th>
										<th>Consumer</th>
										<th>Contact</th>
										<th>Quantity</th>
										<th>Total Price</th>
										<th>Status</th>
										<th>Order Date</th>
										<th>Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($orders as $order) { ?>
										<tr class="order-row" data-order-id="<?php echo e($order['id']); ?>">
											<td class="order-id">
												<strong>#<?php echo e($order['id']); ?></strong>
											</td>
											<td class="consumer-name">
												<div class="consumer-avatar">
													<?php echo strtoupper(substr($order['consumer_name'], 0, 1)); ?>
												</div>
												<div class="consumer-details">
													<strong><?php echo e($order['consumer_name']); ?></strong>
													<small><?php echo e($order['consumer_email']); ?></small>
												</div>
											</td>
											<td class="contact-info">
												<div class="contact-details">
													📞 <?php echo e($order['consumer_phone'] ?: 'Not provided'); ?><br>
													🏠 <?php echo e(substr($order['consumer_address'], 0, 30)); ?><?php echo strlen($order['consumer_address']) > 30 ? '...' : ''; ?>
												</div>
											</td>
											<td class="quantity">
												<span class="quantity-badge"><?php echo e($order['quantity']); ?> <?php echo e($product['quantity_unit'] ?? 'kg'); ?></span>
											</td>
											<td class="total-price">
												<strong>₹<?php echo e(number_format($order['quantity'] * $product['price'], 2)); ?></strong>
											</td>
											<td class="status">
												<span class="status-badge status-<?php echo e($order['status']); ?>">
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
											</td>
											<td class="order-date">
												<?php echo e(date('M d, Y', strtotime($order['created_at']))); ?><br>
												<small><?php echo e(date('H:i', strtotime($order['created_at']))); ?></small>
											</td>
											<td class="actions">
												<div class="action-buttons">
													<button class="action-btn view-btn" onclick="viewOrderDetails(<?php echo e($order['id']); ?>)">
														👁️ View
													</button>
													<form method="post" action="orders.php" style="display: inline;">
														<?php echo csrf_input(); ?>
														<input type="hidden" name="id" value="<?php echo e($order['id']); ?>">
														<input type="hidden" name="consumer_id" value="<?php echo e($order['consumer_id']); ?>">
														<select name="status" onchange="this.form.submit()" class="status-select">
															<option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
															<option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
															<option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
															<option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
															<option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
														</select>
													</form>
												</div>
											</td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
					</div>

					<!-- Order Details Modal -->
					<div id="orderModal" class="order-modal" style="display: none;">
						<div class="modal-content">
							<div class="modal-header">
								<h4>Order Details</h4>
								<button class="modal-close" onclick="closeOrderModal()">&times;</button>
							</div>
							<div class="modal-body" id="orderDetailsContent">
								<!-- Order details will be populated here -->
							</div>
						</div>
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

<script>
// Professional Order Details Modal
function viewOrderDetails(orderId) {
    // Find the order data from the table row
    const orderRow = document.querySelector(`[data-order-id="${orderId}"]`);
    if (!orderRow) return;

    // Extract order information from the row
    const orderIdCell = orderRow.querySelector('.order-id strong');
    const consumerName = orderRow.querySelector('.consumer-details strong').textContent;
    const consumerEmail = orderRow.querySelector('.consumer-details small').textContent;
    const contactInfo = orderRow.querySelector('.contact-details').innerHTML;
    const quantity = orderRow.querySelector('.quantity-badge').textContent;
    const totalPrice = orderRow.querySelector('.total-price strong').textContent;
    const statusBadge = orderRow.querySelector('.status-badge').outerHTML;
    const orderDate = orderRow.querySelector('.order-date').innerHTML;

    // Create detailed modal content
    const modalContent = `
        <div class="order-detail-grid">
            <div class="order-summary">
                <h5>📋 Order Summary</h5>
                <div class="summary-items">
                    <div class="summary-item">
                        <span class="label">Order ID:</span>
                        <span class="value">${orderIdCell.textContent}</span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Product:</span>
                        <span class="value"><?php echo e($product['name']); ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Quantity:</span>
                        <span class="value">${quantity}</span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Total Price:</span>
                        <span class="value price-highlight">${totalPrice}</span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Status:</span>
                        <span class="value">${statusBadge}</span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Order Date:</span>
                        <span class="value">${orderDate}</span>
                    </div>
                </div>
            </div>

            <div class="consumer-details-section">
                <h5>👤 Consumer Details</h5>
                <div class="consumer-info-card">
                    <div class="consumer-header">
                        <div class="consumer-avatar-large">
                            ${consumerName.charAt(0).toUpperCase()}
                        </div>
                        <div class="consumer-name-large">
                            <strong>${consumerName}</strong>
                            <small>${consumerEmail}</small>
                        </div>
                    </div>
                    <div class="consumer-contact-info">
                        ${contactInfo}
                    </div>
                </div>
            </div>
        </div>
    `;

    document.getElementById('orderDetailsContent').innerHTML = modalContent;
    document.getElementById('orderModal').style.display = 'flex';
}

function closeOrderModal() {
    document.getElementById('orderModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('orderModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('orderModal').style.display === 'flex') {
        closeOrderModal();
    }
});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
