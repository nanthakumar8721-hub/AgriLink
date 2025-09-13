<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('customer');

$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) { set_flash('danger', 'Invalid request.'); redirect('customer/notifications.php'); }
	$pdo->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([current_user()['id']]);
	set_flash('success', 'Notifications marked as read.');
	redirect('customer/notifications.php');
}

$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([current_user()['id']]);
$items = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<div class="grid">
	<div class="col-12">
		<div class="card">
			<h3>Notifications</h3>
			<form method="post" style="margin-bottom:0.5rem;">
				<?php echo csrf_input(); ?>
				<button class="btn" type="submit">Mark all as read</button>
			</form>
			<ul>
				<?php foreach ($items as $n) { ?>
					<li class="notification-item" style="opacity: <?php echo $n['is_read'] ? '0.6' : '1'; ?>">
						<?php if ($n['order_id']) { ?>
							<a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/customer/orders.php#order-<?php echo e($n['order_id']); ?>">
								<?php echo e($n['message']); ?>
								<small style="color:#94a3b8;"> (<?php echo e($n['created_at']); ?>)</small>
								<span class="order-link"> → View Order</span>
							</a>
						<?php } else { ?>
							<?php echo e($n['message']); ?>
							<small style="color:#94a3b8;"> (<?php echo e($n['created_at']); ?>)</small>
						<?php } ?>
					</li>
				<?php } ?>
			</ul>
		</div>
	</div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>


