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
	// Notify customer about update
	$customerId = (int)($_POST['customer_id'] ?? 0);
	if ($customerId) {
		create_notification($customerId, 'Order #' . $id . ' status updated to ' . $status, $id);
	}
	set_flash('success', 'Order status updated.');
	redirect('farmer/orders.php');
}

$stmt = $pdo->prepare('SELECT o.*, u.name as customer_name, p.name as product_name FROM orders o JOIN users u ON o.customer_id=u.id JOIN products p ON o.product_id=p.id WHERE o.farmer_id=? ORDER BY o.created_at DESC');
$stmt->execute([current_user()['id']]);
$orders = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<div class="grid">
	<div class="col-12">
		<div class="card">
			<h3>Customer Orders</h3>
			<table class="table">
				<thead>
					<tr>
						<th>#</th>
						<th>Customer</th>
						<th>Product</th>
						<th>Qty</th>
						<th>Total</th>
						<th>Status</th>
						<th>Update</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($orders as $o) { ?>
					<tr id="order-<?php echo e($o['id']); ?>">
						<td><?php echo e($o['id']); ?></td>
						<td><?php echo e($o['customer_name']); ?></td>
						<td><?php echo e($o['product_name']); ?></td>
						<td><?php echo e($o['quantity']); ?></td>
						<td>₹<?php echo e(number_format($o['total_price'],2)); ?></td>
						<td><?php echo e($o['status']); ?></td>
						<td>
							<form method="post" class="inline">
								<?php echo csrf_input(); ?>
								<input type="hidden" name="id" value="<?php echo e($o['id']); ?>">
								<input type="hidden" name="customer_id" value="<?php echo e($o['customer_id']); ?>">
								<select name="status">
									<?php foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s) { ?>
										<option value="<?php echo e($s); ?>" <?php echo $o['status']===$s?'selected':''; ?>><?php echo e(ucfirst($s)); ?></option>
									<?php } ?>
								</select>
								<button class="btn" type="submit">Save</button>
							</form>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>


