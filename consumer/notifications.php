<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('consumer');

$pdo = get_pdo();

// Handle marking individual notification as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark_read') {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) {
		http_response_code(403);
		exit('Invalid request');
	}
	$id = (int)($_POST['id'] ?? 0);
	$pdo->prepare('UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?')->execute([$id, current_user()['id']]);
	exit('OK');
}

$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([current_user()['id']]);
$items = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>

<!-- Professional Consumer Notifications Page Styling -->
<style>
.consumer-notifications-header {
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

.consumer-notifications-header::before {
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

.consumer-notifications-header h1 {
	font-size: 2.5rem;
	font-weight: 800;
	margin: 0;
	text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
	position: relative;
	z-index: 2;
}

.consumer-notifications-header p {
	font-size: 1.2rem;
	margin: 0.5rem 0 0 0;
	opacity: 0.9;
	position: relative;
	z-index: 2;
}

.consumer-notifications-stats {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 1.5rem;
	margin-bottom: 2rem;
}

.consumer-notification-stat-card {
	background: rgba(17, 24, 39, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(34, 197, 94, 0.2);
	border-radius: 16px;
	padding: 1.75rem;
	text-align: center;
	transition: all 0.3s ease;
	box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
	min-height: 120px;
	display: flex;
	flex-direction: column;
	justify-content: center;
	align-items: center;
	position: relative;
	overflow: hidden;
}

.consumer-notification-stat-card::before {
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

.consumer-notification-stat-card:hover::before {
	opacity: 1;
}

.consumer-notification-stat-icon {
	font-size: 2rem;
	margin-bottom: 0.5rem;
	opacity: 0.8;
}

.consumer-notification-stat-number {
	font-size: 2.5rem;
	font-weight: 800;
	color: var(--accent);
	margin-bottom: 0.5rem;
	text-shadow: 0 0 10px rgba(34, 197, 94, 0.3);
}

.consumer-notification-stat-label {
	color: var(--muted);
	font-size: 0.9rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 1px;
}

.consumer-notifications-container {
	background: rgba(17, 24, 39, 0.9);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(34, 197, 94, 0.15);
	border-radius: 16px;
	padding: 2rem;
	box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
	transition: all 0.3s ease;
	position: relative;
	overflow: hidden;
}

.consumer-notifications-container::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, var(--accent), var(--accent-2));
}

.consumer-notifications-container:hover {
	border-color: rgba(34, 197, 94, 0.25);
	box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2);
}

.consumer-notifications-header-section {
	margin-bottom: 1.5rem;
	padding-bottom: 1rem;
	border-bottom: 1px solid rgba(34, 197, 94, 0.1);
}

.consumer-notifications-header-section h3 {
	display: flex;
	align-items: center;
	gap: 0.5rem;
	font-size: 1.5rem;
	font-weight: 700;
	margin: 0;
	color: var(--accent);
}

.consumer-notifications-header-section p {
	margin: 0.25rem 0 0 0;
	font-size: 0.9rem;
	color: var(--muted);
	line-height: 1.4;
}

.notification-card {
	background: rgba(17, 24, 39, 0.6);
	border: 1px solid rgba(34, 197, 94, 0.1);
	border-radius: 12px;
	padding: 1.5rem;
	margin-bottom: 1rem;
	transition: all 0.3s ease;
	cursor: pointer;
	position: relative;
	overflow: hidden;
}

.notification-card::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	bottom: 0;
	width: 4px;
	background: var(--accent);
	opacity: 0;
	transition: opacity 0.3s ease;
}

.notification-card.unread::before {
	opacity: 1;
}

.notification-card:hover {
	background: rgba(17, 24, 39, 0.8);
	border-color: rgba(34, 197, 94, 0.2);
	transform: translateY(-2px);
	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.notification-card.unread {
	background: rgba(34, 197, 94, 0.05);
	border-color: rgba(34, 197, 94, 0.2);
}

.notification-content {
	display: flex;
	justify-content: space-between;
	align-items: flex-start;
	gap: 1rem;
}

.notification-text {
	flex: 1;
	color: var(--text);
	line-height: 1.5;
}

.notification-text.read {
	color: var(--muted);
	opacity: 0.7;
}

.notification-meta {
	display: flex;
	flex-direction: column;
	align-items: flex-end;
	gap: 0.5rem;
	min-width: 120px;
}

.notification-time {
	font-size: 0.8rem;
	color: var(--muted);
	opacity: 0.8;
}

.notification-actions {
	display: flex;
	gap: 0.5rem;
	align-items: center;
}

.notification-status {
	padding: 0.25rem 0.75rem;
	border-radius: 20px;
	font-size: 0.75rem;
	font-weight: 600;
	text-transform: uppercase;
	letter-spacing: 0.5px;
}

.status-unread {
	background: linear-gradient(135deg, #fef3c7, #fde68a);
	color: #92400e;
	border: 1px solid #f59e0b;
}

.status-read {
	background: linear-gradient(135deg, #e5e7eb, #d1d5db);
	color: #6b7280;
	border: 1px solid #9ca3af;
}

.notification-link {
	color: var(--accent);
	text-decoration: none;
	font-weight: 600;
	font-size: 0.9rem;
	transition: all 0.2s ease;
	padding: 0.25rem 0.5rem;
	border-radius: 6px;
}

.notification-link:hover {
	background: rgba(34, 197, 94, 0.1);
	text-decoration: none;
}

.consumer-empty-notifications {
	text-align: center;
	padding: 4rem 2rem;
	color: var(--muted);
}

.consumer-empty-notifications .icon {
	font-size: 5rem;
	margin-bottom: 1.5rem;
	opacity: 0.6;
}

.consumer-empty-notifications h3 {
	color: var(--accent);
	margin-bottom: 1rem;
	font-size: 1.8rem;
}

.consumer-empty-notifications p {
	font-size: 1.1rem;
	line-height: 1.6;
	max-width: 500px;
	margin: 0 auto;
}

/* Responsive Design */
@media (max-width: 768px) {
	.consumer-notifications-header {
		padding: 1.5rem;
		margin-bottom: 1.5rem;
	}

	.consumer-notifications-header h1 {
		font-size: 2rem;
	}

	.consumer-notifications-header p {
		font-size: 1rem;
	}

	.consumer-notifications-stats {
		grid-template-columns: repeat(2, 1fr);
		gap: 1rem;
	}

	.consumer-notification-stat-card {
		padding: 1.25rem;
		min-height: 100px;
	}

	.consumer-notification-stat-icon {
		font-size: 1.75rem;
	}

	.consumer-notification-stat-number {
		font-size: 2rem;
	}

	.consumer-notifications-container {
		padding: 1.5rem;
	}

	.consumer-notifications-header-section h3 {
		font-size: 1.3rem;
	}

	.notification-card {
		padding: 1rem;
	}

	.notification-content {
		flex-direction: column;
		gap: 0.75rem;
	}

	.notification-meta {
		align-items: flex-start;
		min-width: auto;
	}
}

@media (max-width: 480px) {
	.consumer-notifications-stats {
		grid-template-columns: 1fr;
		gap: 0.75rem;
	}

	.consumer-notification-stat-card {
		padding: 1rem;
		min-height: 90px;
	}

	.consumer-notification-stat-icon {
		font-size: 1.5rem;
		margin-bottom: 0.25rem;
	}

	.consumer-notification-stat-number {
		font-size: 1.75rem;
	}

	.consumer-notification-stat-label {
		font-size: 0.8rem;
	}

	.consumer-notifications-header h1 {
		font-size: 1.75rem;
	}

	.consumer-notifications-header p {
		font-size: 0.9rem;
	}

	.consumer-notifications-container {
		padding: 1rem;
	}

	.consumer-notifications-header-section {
		margin-bottom: 1rem;
	}

	.consumer-notifications-header-section h3 {
		font-size: 1.2rem;
	}

	.consumer-notifications-header-section p {
		font-size: 0.85rem;
	}
}
</style>

<?php
// Calculate notification statistics
$totalNotifications = count($items);
$unreadNotifications = count(array_filter($items, fn($n) => !$n['is_read']));
$readNotifications = $totalNotifications - $unreadNotifications;
$orderNotifications = count(array_filter($items, fn($n) => $n['order_id']));
?>

<div class="grid">
	<div class="col-12">
		<!-- Professional Header -->
		<div class="consumer-notifications-header">
			<h1>🔔 Notifications</h1>
			<p>Stay updated with your order activities and important messages</p>
		</div>

		<!-- Statistics Cards -->
		<div class="consumer-notifications-stats">
			<div class="consumer-notification-stat-card">
				<div class="consumer-notification-stat-icon">📬</div>
				<div class="consumer-notification-stat-number"><?php echo $totalNotifications; ?></div>
				<div class="consumer-notification-stat-label">Total Notifications</div>
			</div>
			<div class="consumer-notification-stat-card">
				<div class="consumer-notification-stat-icon">🔵</div>
				<div class="consumer-notification-stat-number"><?php echo $unreadNotifications; ?></div>
				<div class="consumer-notification-stat-label">Unread</div>
			</div>
			<div class="consumer-notification-stat-card">
				<div class="consumer-notification-stat-icon">✅</div>
				<div class="consumer-notification-stat-number"><?php echo $readNotifications; ?></div>
				<div class="consumer-notification-stat-label">Read</div>
			</div>
			<div class="consumer-notification-stat-card">
				<div class="consumer-notification-stat-icon">📦</div>
				<div class="consumer-notification-stat-number"><?php echo $orderNotifications; ?></div>
				<div class="consumer-notification-stat-label">Order Updates</div>
			</div>
		</div>

		<!-- Notifications Container -->
		<div class="consumer-notifications-container">
			<div class="consumer-notifications-header-section">
				<h3>📋 Recent Notifications</h3>
				<p>Click on any notification to mark it as read and view related orders</p>
			</div>

			<?php if (count($items) > 0) { ?>
				<div class="notifications-list">
					<?php foreach ($items as $n) { ?>
						<div class="notification-card <?php echo !$n['is_read'] ? 'unread' : ''; ?>" id="notification-<?php echo e($n['id']); ?>" onclick="markAsRead(<?php echo e($n['id']); ?>)">
							<div class="notification-content">
								<div class="notification-text <?php echo $n['is_read'] ? 'read' : ''; ?>">
									<?php echo e($n['message']); ?>
								</div>
								<div class="notification-meta">
									<div class="notification-time">
										<?php echo e(date('M d, Y H:i', strtotime($n['created_at']))); ?>
									</div>
									<div class="notification-actions">
										<span class="notification-status status-<?php echo $n['is_read'] ? 'read' : 'unread'; ?>">
											<?php echo $n['is_read'] ? 'Read' : 'Unread'; ?>
										</span>
										<?php if ($n['order_id']) { ?>
											<a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/orders.php#order-<?php echo e($n['order_id']); ?>" class="notification-link" onclick="event.stopPropagation(); markAsRead(<?php echo e($n['id']); ?>, true)">
												View Order →
											</a>
										<?php } ?>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
			<?php } else { ?>
				<div class="consumer-empty-notifications">
					<div class="icon">🔔</div>
					<h3>No Notifications Yet</h3>
					<p>You don't have any notifications at the moment. New order updates and important messages will appear here.</p>
				</div>
			<?php } ?>
		</div>
	</div>
</div>

<script>
function markAsRead(notificationId, isLink = false) {
	fetch('<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/notifications.php', {
		method: 'POST',
		headers: {
			'Content-Type': 'application/x-www-form-urlencoded',
		},
		body: 'action=mark_read&id=' + notificationId + '&csrf_token=<?php echo csrf_token(); ?>'
	})
	.then(response => response.text())
	.then(() => {
		document.getElementById('notification-' + notificationId).style.color = '#666';
	})
	.catch(error => console.error('Error:', error));
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>


