<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('farmer');

$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) { set_flash('danger', 'Invalid request.'); redirect('farmer/orders.php'); }
	$id = (int)($_POST['id'] ?? 0);
	$status = $_POST['status'] ?? 'pending';
	$stmt = $pdo->prepare('UPDATE orders SET status=? WHERE id=? AND farmer_id=?');
	$stmt->execute([$status, $id, current_user()['id']]);
	// Notify consumer about update
	$consumerId = (int)($_POST['consumer_id'] ?? 0);
	if ($consumerId) {
		create_notification($consumerId, 'Order #' . $id . ' status updated to ' . $status, $id);
	}
	set_flash('success', 'Order status updated.');
	redirect('farmer/orders.php');
}

$stmt = $pdo->prepare('
    SELECT o.*, u.name as consumer_name, u.email as consumer_email, u.phone as consumer_phone, u.address as consumer_address, p.name as product_name, p.quantity_unit, \'incoming\' as order_type
    FROM orders o
    JOIN users u ON o.consumer_id=u.id
    JOIN products p ON o.product_id=p.id
    WHERE o.farmer_id=?
    UNION ALL
    SELECT o.*, f.name as consumer_name, f.email as consumer_email, f.phone as consumer_phone, f.address as consumer_address, p.name as product_name, p.quantity_unit, \'outgoing\' as order_type
    FROM orders o
    JOIN users f ON o.farmer_id=f.id
    JOIN products p ON o.product_id=p.id
    WHERE o.consumer_id=?
    ORDER BY created_at DESC
');
$stmt->execute([current_user()['id'], current_user()['id']]);
$orders = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>

<!-- Professional Farmer Orders Page Styling -->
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

.farmer-orders-header {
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

.farmer-orders-header::before {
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

.farmer-orders-header h1 {
	font-size: 2.5rem;
	font-weight: 800;
	margin: 0;
	text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
	position: relative;
	z-index: 2;
}

.farmer-orders-header p {
	font-size: 1.2rem;
	margin: 0.5rem 0 0 0;
	opacity: 0.9;
	position: relative;
	z-index: 2;
}

.farmer-orders-stats {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 1.5rem;
	margin-bottom: 2rem;
}

.farmer-stat-card {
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

.farmer-stat-card::before {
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

.farmer-stat-card:hover::before {
	opacity: 1;
}

.farmer-stat-icon {
	font-size: 2rem;
	margin-bottom: 0.5rem;
	opacity: 0.8;
}

.farmer-stat-number {
	font-size: 2.5rem;
	font-weight: 800;
	color: var(--accent);
	margin-bottom: 0.5rem;
	text-shadow: 0 0 10px rgba(34, 197, 94, 0.3);
}

.farmer-stat-label {
	color: var(--muted);
	font-size: 0.9rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 1px;
}

.farmer-orders-table-card {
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

.farmer-orders-table-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, var(--accent), var(--accent-2));
}

.farmer-orders-table-card:hover {
	border-color: rgba(34, 197, 94, 0.25);
	box-shadow: 0 16px 50px var(--shadow);
}

.farmer-table-header {
	margin-bottom: 1.5rem;
	padding-bottom: 1rem;
	border-bottom: 1px solid rgba(34, 197, 94, 0.1);
}

.farmer-table-header h3 {
	display: flex;
	align-items: center;
	gap: 0.5rem;
	font-size: 1.5rem;
	font-weight: 700;
	margin: 0;
}

.farmer-table-header p {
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

.farmer-empty-orders {
	text-align: center;
	padding: 4rem 2rem;
	color: var(--muted);
}

.farmer-empty-orders .icon {
	font-size: 5rem;
	margin-bottom: 1.5rem;
	opacity: 0.6;
}

.farmer-empty-orders h3 {
	color: var(--accent);
	margin-bottom: 1rem;
	font-size: 1.8rem;
}

.farmer-empty-orders p {
	font-size: 1.1rem;
	line-height: 1.6;
	max-width: 500px;
	margin: 0 auto;
}

/* Order Type Styling */
.order-type-badge {
	font-size: 1.2rem;
	display: inline-block;
	padding: 0.25rem;
	border-radius: 50%;
	background: var(--panel);
	border: 2px solid var(--border);
}

.order-type-badge.incoming {
	background: linear-gradient(135deg, #dcfce7, #bbf7d0);
	border-color: #22c55e;
	color: #166534;
}

.order-type-badge.outgoing {
	background: linear-gradient(135deg, #dbeafe, #bfdbfe);
	border-color: #3b82f6;
	color: #1e40af;
}

/* Row styling for different order types */
.incoming-order {
	background: linear-gradient(135deg, rgba(34, 197, 94, 0.02), rgba(34, 197, 94, 0.01));
	border-left: 3px solid #22c55e;
}

.outgoing-order {
	background: linear-gradient(135deg, rgba(59, 130, 246, 0.02), rgba(59, 130, 246, 0.01));
	border-left: 3px solid #3b82f6;
}

.incoming-order:hover {
	background: linear-gradient(135deg, rgba(34, 197, 94, 0.08), rgba(34, 197, 94, 0.04));
}

.outgoing-order:hover {
	background: linear-gradient(135deg, rgba(59, 130, 246, 0.08), rgba(59, 130, 246, 0.04));
}

/* Responsive Design */
@media (max-width: 768px) {
	.farmer-orders-header {
		padding: 1.5rem;
		margin-bottom: 1.5rem;
	}

	.farmer-orders-header h1 {
		font-size: 2rem;
	}

	.farmer-orders-header p {
		font-size: 1rem;
	}

	.farmer-orders-stats {
		grid-template-columns: repeat(2, 1fr);
		gap: 1rem;
	}

	.farmer-stat-card {
		padding: 1.25rem;
		min-height: 100px;
	}

	.farmer-stat-icon {
		font-size: 1.75rem;
	}

	.farmer-stat-number {
		font-size: 2rem;
	}

	.farmer-orders-table-card {
		padding: 1.5rem;
	}

	.farmer-table-header h3 {
		font-size: 1.3rem;
	}

	.enhanced-table th,
	.enhanced-table td {
		padding: 0.75rem 0.5rem;
		font-size: 0.85rem;
	}
}

@media (max-width: 480px) {
	.farmer-orders-stats {
		grid-template-columns: 1fr;
		gap: 0.75rem;
	}

	.farmer-stat-card {
		padding: 1rem;
		min-height: 90px;
	}

	.farmer-stat-icon {
		font-size: 1.5rem;
		margin-bottom: 0.25rem;
	}

	.farmer-stat-number {
		font-size: 1.75rem;
	}

	.farmer-stat-label {
		font-size: 0.8rem;
	}

	.farmer-orders-header h1 {
		font-size: 1.75rem;
	}

	.farmer-orders-header p {
		font-size: 0.9rem;
	}

	.farmer-orders-table-card {
		padding: 1rem;
	}

	.farmer-table-header {
		margin-bottom: 1rem;
	}

	.farmer-table-header h3 {
		font-size: 1.2rem;
	}

	.farmer-table-header p {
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
// Calculate order statistics for farmer
$incomingOrders = array_filter($orders, fn($o) => $o['order_type'] === 'incoming');
$outgoingOrders = array_filter($orders, fn($o) => $o['order_type'] === 'outgoing');

$totalIncomingOrders = count($incomingOrders);
$totalOutgoingOrders = count($outgoingOrders);
$totalOrders = $totalIncomingOrders + $totalOutgoingOrders;

$pendingIncomingOrders = count(array_filter($incomingOrders, fn($o) => $o['status'] === 'pending'));
$deliveredIncomingOrders = count(array_filter($incomingOrders, fn($o) => $o['status'] === 'delivered'));
$totalRevenue = array_sum(array_column($incomingOrders, 'total_price'));
$totalSpent = array_sum(array_column($outgoingOrders, 'total_price'));
?>
<div class="grid">
	<div class="col-12">
		<!-- Professional Header -->
		<div class="farmer-orders-header">
			<h1>📋 My Orders</h1>
			<p>Manage orders received for your products and track orders you've placed</p>
		</div>

		<!-- Statistics Cards -->
		<div class="farmer-orders-stats">
			<div class="farmer-stat-card">
				<div class="farmer-stat-icon">📦</div>
				<div class="farmer-stat-number"><?php echo $totalIncomingOrders; ?></div>
				<div class="farmer-stat-label">Orders Received</div>
			</div>
			<div class="farmer-stat-card">
				<div class="farmer-stat-icon">🛒</div>
				<div class="farmer-stat-number"><?php echo $totalOutgoingOrders; ?></div>
				<div class="farmer-stat-label">Orders Placed</div>
			</div>
			<div class="farmer-stat-card">
				<div class="farmer-stat-icon">💰</div>
				<div class="farmer-stat-number">₹<?php echo number_format($totalRevenue, 0); ?></div>
				<div class="farmer-stat-label">Revenue</div>
			</div>
			<div class="farmer-stat-card">
				<div class="farmer-stat-icon">💸</div>
				<div class="farmer-stat-number">₹<?php echo number_format($totalSpent, 0); ?></div>
				<div class="farmer-stat-label">Spent</div>
			</div>
		</div>

		<!-- Orders Table -->
		<div class="farmer-orders-table-card">
			<div class="farmer-table-header">
				<h3>📋 Order Management</h3>
				<p>View and manage all your orders - both received and placed</p>
			</div>
			<table class="table enhanced-table">
				<thead>
					<tr>
						<th>Type</th>
						<th>#</th>
						<th>Party</th>
						<th>Product</th>
						<th>Qty</th>
						<th>Total</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (count($orders) > 0) { ?>
						<?php foreach ($orders as $o) { ?>
						<tr id="order-<?php echo e($o['id']); ?>" class="order-row <?php echo $o['order_type'] === 'incoming' ? 'incoming-order' : 'outgoing-order'; ?>" onclick="toggleOrderDetails(<?php echo e($o['id']); ?>)" style="cursor: pointer;">
							<td>
								<span class="order-type-badge <?php echo $o['order_type']; ?>">
									<?php echo $o['order_type'] === 'incoming' ? '📥' : '📤'; ?>
								</span>
							</td>
							<td>
								<span style="font-weight: 700; color: var(--accent);">#<?php echo e($o['id']); ?></span>
							</td>
							<td>
								<div style="font-weight: 600; color: var(--text);"><?php echo e($o['consumer_name']); ?></div>
								<div class="click-indicator">Click to view details</div>
							</td>
							<td>
								<div style="font-weight: 600; color: var(--text);"><?php echo e($o['product_name']); ?></div>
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
							<td onclick="event.stopPropagation()">
								<?php if ($o['order_type'] === 'incoming') { ?>
									<form method="post" class="inline" onclick="event.stopPropagation()">
										<?php echo csrf_input(); ?>
										<input type="hidden" name="id" value="<?php echo e($o['id']); ?>">
										<input type="hidden" name="consumer_id" value="<?php echo e($o['consumer_id']); ?>">
										<select name="status" onclick="event.stopPropagation()" style="margin-right: 0.5rem; padding: 0.25rem 0.5rem; border-radius: 6px; border: 1px solid var(--border); background: var(--input-bg); color: var(--text);">
											<?php foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s) { ?>
												<option value="<?php echo e($s); ?>" <?php echo $o['status']===$s?'selected':''; ?>><?php echo e(ucfirst($s)); ?></option>
											<?php } ?>
										</select>
										<button class="btn" type="submit" onclick="event.stopPropagation()" style="padding: 0.25rem 0.75rem; font-size: 0.85rem;">Update</button>
									</form>
								<?php } else { ?>
									<span style="color: var(--muted); font-size: 0.85rem;">View Only</span>
								<?php } ?>
							</td>
						</tr>
					<tr id="details-<?php echo e($o['id']); ?>" class="order-details-row" style="display: none;">
						<td colspan="8">
							<div class="order-details-content">
								<div class="product-details-section">
									<h5>📦 Order Details</h5>
									<div class="details-grid">
										<div class="detail-item">
											<span class="detail-label">Product:</span>
											<span class="detail-value"><?php echo e($o['product_name']); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Quantity:</span>
											<span class="detail-value"><?php echo e($o['quantity']); ?> <?php echo e($o['quantity_unit'] ?? 'kg'); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Total Price:</span>
											<span class="detail-value price-highlight">₹<?php echo e(number_format($o['total_price'], 2)); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Order Date:</span>
											<span class="detail-value"><?php echo e(date('M d, Y H:i', strtotime($o['created_at']))); ?></span>
										</div>
									</div>
								</div>
								<div class="party-details-section">
									<h5><?php echo $o['order_type'] === 'incoming' ? '👤 Consumer Details' : '👨‍🌾 Farmer Details'; ?></h5>
									<div class="details-grid">
										<div class="detail-item">
											<span class="detail-label">Name:</span>
											<span class="detail-value"><?php echo e($o['consumer_name']); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Email:</span>
											<span class="detail-value"><?php echo e($o['consumer_email']); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Phone:</span>
											<span class="detail-value"><?php echo e($o['consumer_phone'] ?: 'Not provided'); ?></span>
										</div>
										<div class="detail-item">
											<span class="detail-label">Address:</span>
											<span class="detail-value"><?php echo e($o['consumer_address'] ?: 'Not provided'); ?></span>
										</div>
									</div>
								</div>
							</div>
						</td>
					</tr>
						<?php } ?>
					<?php } else { ?>
						<tr>
							<td colspan="8">
								<div class="farmer-empty-orders">
									<div class="icon">📦</div>
									<h3>No Orders Yet</h3>
									<p>You haven't received or placed any orders yet. Start by browsing products or managing your own products!</p>
									<div style="display: flex; gap: 1rem; margin-top: 1rem;">
										<a href="../consumer/browse.php" class="btn">Browse Products</a>
										<a href="products.php" class="btn">Manage Products</a>
									</div>
								</div>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
function toggleOrderDetails(orderId) {
	const detailsRow = document.getElementById('details-' + orderId);

	// Hide all other detail rows first
	const allDetailRows = document.querySelectorAll('.order-details-row');
	allDetailRows.forEach(row => {
		if (row.id !== 'details-' + orderId) {
			row.style.display = 'none';
		}
	});

	// Toggle the clicked detail row
	if (detailsRow.style.display === 'none') {
		detailsRow.style.display = 'table-row';
	} else {
		detailsRow.style.display = 'none';
	}
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>


