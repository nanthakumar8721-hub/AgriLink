<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('customer');

$pdo = get_pdo();

$stmt = $pdo->prepare('SELECT o.*, p.name as product_name FROM orders o JOIN products p ON o.product_id=p.id WHERE o.customer_id=? ORDER BY o.created_at DESC');
$stmt->execute([current_user()['id']]);
$orders = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<div class="grid">
	<div class="col-12">
		<div class="card">
			<h3>My Orders</h3>
			<table class="table">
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
					<?php foreach ($orders as $o) { ?>
					<tr id="order-<?php echo e($o['id']); ?>">
						<td><?php echo e($o['id']); ?></td>
						<td><?php echo e($o['product_name']); ?></td>
						<td><?php echo e($o['quantity']); ?></td>
						<td>₹<?php echo e(number_format($o['total_price'],2)); ?></td>
						<td><?php echo e($o['status']); ?></td>
						<td><?php echo e($o['created_at']); ?></td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>


