<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('consumer');

$pdo = get_pdo();

$stmt = $pdo->prepare('SELECT o.*, p.name as product_name, p.price, p.quantity as available_quantity, p.quantity_unit, p.harvest_date, p.image_path, u.name as farmer_name, u.email as farmer_email, u.phone as farmer_phone, u.address as farmer_address FROM orders o JOIN products p ON o.product_id=p.id JOIN users u ON o.farmer_id=u.id WHERE o.consumer_id=? ORDER BY o.created_at DESC');
$stmt->execute([current_user()['id']]);
$orders = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>

<!-- Professional Orders Page Styling -->
<style>
.order-row:hover {
	background: linear-gradient(135deg, rgba(34, 197, 94, 0.08), rgba(34, 197, 94, 0.04)) !important;
	transform: translateX(2px);
	transition: all 0.3s ease;
}

.status-badge {
	padding: 0.25rem 0.75rem;
	border-radius: 20px;
	font-size: 0.8rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.5px;
	display: inline-block;
	min-width: 80px;
	text-align: center;
}

.status-pending {
	background: linear-gradient(135deg, #fef3c7, #fde68a);
	color: #92400e;
	border: 1px solid #f59e0b;
}

.status-confirmed {
	background: linear-gradient(135deg, #dbeafe, #bfdbfe);
	color: #1e40af;
	border: 1px solid #3b82f6;
}

.status-shipped {
	background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
	color: #3730a3;
	border: 1px solid #6366f1;
}

.status-delivered {
	background: linear-gradient(135deg, #dcfce7, #bbf7d0);
	color: #166534;
	border: 1px solid #22c55e;
}

.status-cancelled {
	background: linear-gradient(135deg, #fee2e2, #fecaca);
	color: #991b1b;
	border: 1px solid #ef4444;
}

.orders-header {
	background: linear-gradient(135deg, var(--accent), var(--accent-2));
	color: white;
	padding: 2rem;
	border-radius: 15px;
	margin-bottom: 2rem;
	box-shadow: 0 10px 30px rgba(34, 197, 94, 0.3);
	text-align: center;
	position: relative;
	overflow: hidden;
}

.orders-header::before {
	content: '';
	position: absolute;
	top: -50%;
	left: -50%;
	width: 200%;
	height: 200%;
	background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
	animation: pulse 4s ease-in-out infinite;
}

@keyframes pulse {
	0%, 100% { transform: scale(1); opacity: 0.5; }
	50% { transform: scale(1.1); opacity: 0.8; }
}

.orders-header h1 {
	font-size: 2.5rem;
	font-weight: 800;
	margin: 0;
	text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
	position: relative;
	z-index: 2;
}

.orders-header p {
	font-size: 1.2rem;
	margin: 0.5rem 0 0 0;
	opacity: 0.9;
	position: relative;
	z-index: 2;
}

.orders-stats {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 1.5rem;
	margin-bottom: 2rem;
}

.stat-card {
	background: var(--card-bg);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(34, 197, 94, 0.2);
	border-radius: 16px;
	padding: 1.75rem;
	text-align: center;
	transition: all 0.3s ease;
	box-shadow: 0 6px 20px var(--shadow);
	min-height: 120px;
	display: flex;
	flex-direction: column;
	justify-content: center;
	align-items: center;
	position: relative;
	overflow: hidden;
}

.stat-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 3px;
	background: linear-gradient(90deg, var(--accent), var(--accent-2));
	opacity: 0;
	transition: opacity 0.3s ease;
}

.stat-card:hover::before {
	opacity: 1;
}

.stat-card:hover {
	transform: translateY(-5px);
	box-shadow: 0 8px 25px rgba(34, 197, 94, 0.2);
	border-color: rgba(34, 197, 94, 0.4);
}

.stat-icon {
	font-size: 2rem;
	margin-bottom: 0.5rem;
	opacity: 0.8;
}

.stat-number {
	font-size: 2.5rem;
	font-weight: 800;
	color: var(--accent);
	margin-bottom: 0.5rem;
	text-shadow: 0 0 10px rgba(34, 197, 94, 0.3);
}

.stat-label {
	color: var(--muted);
	font-size: 0.9rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 1px;
}

.orders-table-card {
	background: var(--card-bg);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(34, 197, 94, 0.15);
	border-radius: 16px;
	padding: 2rem;
	box-shadow: 0 12px 40px var(--shadow);
	transition: all 0.3s ease;
	position: relative;
	overflow: hidden;
}

.orders-table-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, var(--accent), var(--accent-2));
}

.orders-table-card:hover {
	border-color: rgba(34, 197, 94, 0.25);
	box-shadow: 0 16px 50px var(--shadow);
}

.table-header {
	margin-bottom: 1.5rem;
	padding-bottom: 1rem;
	border-bottom: 1px solid rgba(34, 197, 94, 0.1);
}

.table-header h3 {
	display: flex;
	align-items: center;
	gap: 0.5rem;
	font-size: 1.5rem;
	font-weight: 700;
	margin: 0;
}

.table-header p {
	margin: 0.25rem 0 0 0;
	font-size: 0.9rem;
	color: var(--muted);
	line-height: 1.4;
}

.enhanced-table {
	border-radius: 12px;
	overflow: hidden;
	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
	border: 1px solid rgba(34, 197, 94, 0.1);
}

.enhanced-table thead {
	background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.05));
}

.enhanced-table th {
	padding: 1rem;
	font-weight: 700;
	color: var(--accent);
	text-transform: uppercase;
	font-size: 0.85rem;
	letter-spacing: 1px;
	border-bottom: 2px solid rgba(34, 197, 94, 0.2);
}

.enhanced-table td {
	padding: 1rem;
	border-bottom: 1px solid rgba(34, 197, 94, 0.1);
	transition: all 0.2s ease;
}

.enhanced-table tbody tr {
	transition: all 0.3s ease;
}

.enhanced-table tbody tr:hover {
	background: rgba(34, 197, 94, 0.02);
}

.click-indicator {
	color: var(--muted);
	font-size: 0.8rem;
	font-style: italic;
	margin-top: 0.5rem;
	opacity: 0.7;
}

.empty-orders {
	text-align: center;
	padding: 4rem 2rem;
	color: var(--muted);
}

.empty-orders .icon {
	font-size: 5rem;
	margin-bottom: 1.5rem;
	opacity: 0.6;
}

.empty-orders h3 {
	color: var(--accent);
	margin-bottom: 1rem;
	font-size: 1.8rem;
}

.empty-orders p {
	font-size: 1.1rem;
	line-height: 1.6;
	max-width: 500px;
	margin: 0 auto;
}

/* Responsive Design */
@media (max-width: 768px) {
	.orders-header {
		padding: 1.5rem;
		margin-bottom: 1.5rem;
	}

	.orders-header h1 {
		font-size: 2rem;
	}

	.orders-header p {
		font-size: 1rem;
	}

	.orders-stats {
		grid-template-columns: repeat(2, 1fr);
		gap: 1rem;
	}

	.stat-card {
		padding: 1.25rem;
		min-height: 100px;
	}

	.stat-icon {
		font-size: 1.75rem;
	}

	.stat-number {
		font-size: 2rem;
	}

	.orders-table-card {
		padding: 1.5rem;
	}

	.table-header h3 {
		font-size: 1.3rem;
	}

	.enhanced-table th,
	.enhanced-table td {
		padding: 0.75rem 0.5rem;
		font-size: 0.85rem;
	}
}

@media (max-width: 480px) {
	.orders-stats {
		grid-template-columns: 1fr;
		gap: 0.75rem;
	}

	.stat-card {
		padding: 1rem;
		min-height: 90px;
	}

	.stat-icon {
		font-size: 1.5rem;
		margin-bottom: 0.25rem;
	}

	.stat-number {
		font-size: 1.75rem;
	}

	.stat-label {
		font-size: 0.8rem;
	}

	.orders-header h1 {
		font-size: 1.75rem;
	}

	.orders-header p {
		font-size: 0.9rem;
	}

	.orders-table-card {
		padding: 1rem;
	}

	.table-header {
		margin-bottom: 1rem;
	}

	.table-header h3 {
		font-size: 1.2rem;
	}

	.table-header p {
		font-size: 0.85rem;
	}

	.enhanced-table {
		font-size: 0.8rem;
	}

	.enhanced-table th,
	.enhanced-table td {
		padding: 0.5rem 0.25rem;
	}
}
</style>

<?php
// Calculate order statistics
$totalOrders = count($orders);
$pendingOrders = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));
$deliveredOrders = count(array_filter($orders, fn($o) => $o['status'] === 'delivered'));
$totalSpent = array_sum(array_column($orders, 'total_price'));
?>

<div class="grid">
	<div class="col-12">
		<!-- Professional Header -->
		<div class="orders-header">
			<h1>📋 My Orders</h1>
			<p>Track and manage all your agricultural product purchases</p>
		</div>

		<!-- Statistics Cards -->
		<div class="orders-stats">
			<div class="stat-card">
				<div class="stat-icon">📦</div>
				<div class="stat-number"><?php echo $totalOrders; ?></div>
				<div class="stat-label">Total Orders</div>
			</div>
			<div class="stat-card">
				<div class="stat-icon">⏳</div>
				<div class="stat-number"><?php echo $pendingOrders; ?></div>
				<div class="stat-label">Pending Orders</div>
			</div>
			<div class="stat-card">
				<div class="stat-icon">✅</div>
				<div class="stat-number"><?php echo $deliveredOrders; ?></div>
				<div class="stat-label">Delivered Orders</div>
			</div>
			<div class="stat-card">
				<div class="stat-icon">💰</div>
				<div class="stat-number">₹<?php echo number_format($totalSpent, 0); ?></div>
				<div class="stat-label">Total Spent</div>
			</div>
		</div>

		<!-- Orders Table -->
		<div class="orders-table-card">
			<div class="table-header">
				<h3 style="color: var(--accent); margin: 0; font-size: 1.5rem;">📋 Order History</h3>
				<p style="color: var(--muted); margin: 0.25rem 0 0 0; font-size: 0.9rem;">Click on any order to view detailed information</p>
			</div>
			<table class="table enhanced-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Product</th>
						<th>Qty</th>
						<th>Total</th>
						<th>Status</th>
						<th>Placed</th>
					</tr>
				</thead>
				<tbody>
					<?php if (count($orders) > 0) { ?>
						<?php foreach ($orders as $o) { ?>
						<tr id="order-<?php echo e($o['id']); ?>" class="order-row" onclick="toggleOrderDetails(<?php echo e($o['id']); ?>)" style="cursor: pointer;">
							<td>
								<span style="font-weight: 700; color: var(--accent);">#<?php echo e($o['id']); ?></span>
							</td>
							<td>
								<div style="font-weight: 600; color: var(--text);"><?php echo e($o['product_name']); ?></div>
								<div class="click-indicator">Click to view details</div>
							</td>
							<td>
								<span style="font-weight: 600; color: var(--accent);"><?php echo e($o['quantity']); ?> <?php echo e($o['quantity_unit'] ?? 'kg'); ?></span>
							</td>
							<td>
								<span style="font-weight: 700; font-size: 1.1rem;">₹<?php echo e(number_format($o['total_price'],2)); ?></span>
							</td>
							<td>
								<span class="status-badge status-<?php echo e($o['status']); ?>">
									<?php echo e(ucfirst($o['status'])); ?>
								</span>
							</td>
							<td>
								<div style="font-size: 0.9rem; color: var(--muted);">
									<?php echo e(date('M d, Y', strtotime($o['created_at']))); ?>
								</div>
								<div style="font-size: 0.8rem; color: var(--muted); opacity: 0.7;">
									<?php echo e(date('H:i', strtotime($o['created_at']))); ?>
								</div>
							</td>
						</tr>
					<tr id="details-<?php echo e($o['id']); ?>" class="order-details-row" style="display: none;">
						<td colspan="6">
							<div class="order-details-content">
								<div class="product-details-section">
									<h5>📦 Product Details</h5>
									<div class="details-grid">
										<div class="detail-item">
											<span class="detail-label">Name:</span>
											<span class="detail-value"><?php echo e($o['product_name']); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Price:</span>
											<span class="detail-value price-highlight">₹<?php echo e(number_format($o['price'], 2)); ?> (per <?php echo e($o['quantity_unit'] ?? 'kg'); ?>)</span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Harvest Date:</span>
											<span class="detail-value"><?php echo e($o['harvest_date']); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Available Quantity:</span>
											<span class="detail-value"><?php echo e($o['available_quantity']); ?> <?php echo e($o['quantity_unit'] ?? 'kg'); ?></span>
										</div>
									</div>
								</div>
								<div class="farmer-details-section">
									<h5>👤 Farmer Details</h5>
									<div class="details-grid">
										<div class="detail-item">
											<span class="detail-label">Name:</span>
											<span class="detail-value"><?php echo e($o['farmer_name']); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Email:</span>
											<span class="detail-value"><?php echo e($o['farmer_email']); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Phone:</span>
											<span class="detail-value"><?php echo e($o['farmer_phone'] ?: 'Not provided'); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Address:</span>
											<span class="detail-value"><?php echo e($o['farmer_address'] ?: 'Not provided'); ?></span>
										</div>
									</div>
								</div>
							</div>
						</td>
					</tr>
						<?php } ?>
					<?php } else { ?>
						<tr>
							<td colspan="6">
								<div class="empty-orders">
									<div class="icon">📦</div>
									<h3>No Orders Yet</h3>
									<p>You haven't placed any orders yet. Browse our fresh products and start shopping!</p>
									<a href="browse.php" class="btn" style="margin-top: 1rem;">Browse Products</a>
								</div>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Order Details Modal -->
<div id="orderModal" class="product-dashboard" style="display: none;">
	<div class="dashboard-header">
		<h4>Order Details</h4>
		<button class="close-btn" id="closeModalBtn" title="Close">&times;</button>
	</div>
	<div class="dashboard-content">
		<div class="product-info" id="orderDetails">
			<!-- Order details will be populated here -->
		</div>
	</div>
</div>

<script>
function toggleOrderDetails(orderId) {
	const detailsRow = document.getElementById('details-' + orderId);
	if (detailsRow.style.display === 'none') {
		detailsRow.style.display = 'table-row';
	} else {
		detailsRow.style.display = 'none';
	}
}

window.orderData = {
	<?php foreach ($orders as $index => $o) { ?>
		'<?php echo e($o['id']); ?>': {
			id: '<?php echo e($o['id']); ?>',
			product_name: '<?php echo addslashes($o['product_name']); ?>',
			price: '<?php echo e($o['price']); ?>',
			quantity: '<?php echo e($o['quantity']); ?>',
			quantity_unit: '<?php echo e($o['quantity_unit'] ?? 'kg'); ?>',
			total_price: '<?php echo e(number_format($o['total_price'], 2)); ?>',
			harvest_date: '<?php echo e($o['harvest_date']); ?>',
			status: '<?php echo e($o['status']); ?>',
			created_at: '<?php echo e($o['created_at']); ?>',
			farmer_name: '<?php echo addslashes($o['farmer_name']); ?>',
			farmer_email: '<?php echo addslashes($o['farmer_email']); ?>',
			farmer_phone: '<?php echo addslashes($o['farmer_phone'] ?? ''); ?>',
			farmer_address: '<?php echo addslashes($o['farmer_address'] ?? ''); ?>'
		}<?php if ($index < count($orders) - 1) echo ','; ?>
	<?php } ?>
};
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>


