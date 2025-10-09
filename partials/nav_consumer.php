<?php
$base = rtrim(BASE_URL, '/');
$current = $_SERVER['SCRIPT_NAME'] ?? '';
$user = current_user();
?>

<!-- Main Navigation -->
<div class="nav-main">
	<a href="<?php echo e($base); ?>/consumer/dashboard.php" class="nav-item <?php echo strpos($current, '/consumer/dashboard.php') !== false ? 'active' : ''; ?>">
		<span class="nav-icon">🏠</span>
		<span class="nav-text">Dashboard</span>
	</a>

	<a href="<?php echo e($base); ?>/consumer/browse.php" class="nav-item <?php echo strpos($current, '/consumer/browse.php') !== false ? 'active' : ''; ?>">
		<span class="nav-icon">🛒</span>
		<span class="nav-text">Marketplace</span>
	</a>

	<a href="<?php echo e($base); ?>/consumer/orders.php" class="nav-item <?php echo strpos($current, '/consumer/orders.php') !== false ? 'active' : ''; ?>">
		<span class="nav-icon">📋</span>
		<span class="nav-text">My Orders</span>
	</a>

	<a href="<?php echo e($base); ?>/consumer/notifications.php" class="nav-item <?php echo strpos($current, '/consumer/notifications.php') !== false ? 'active' : ''; ?>">
		<span class="nav-icon">🔔</span>
		<span class="nav-text">Notifications</span>
	</a>
</div>

<!-- User Profile Section -->
<div class="nav-user">
	<div class="user-profile-section">
		<div class="user-avatar">
			<span class="user-icon">👤</span>
		</div>
		<div class="user-info">
			<span class="user-name"><?php echo e($user['name']); ?></span>
			<span class="user-role">Consumer</span>
		</div>
		<a href="<?php echo e($base); ?>/logout.php" class="logout-btn" title="Logout">
			<span class="logout-icon">🚪</span>
		</a>
	</div>
</div>


