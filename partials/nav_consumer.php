<?php
$base = rtrim(BASE_URL, '/');
$current = $_SERVER['SCRIPT_NAME'] ?? '';
$user = current_user();
?>
<a href="<?php echo e($base); ?>/consumer/dashboard.php" class="<?php echo strpos($current, '/consumer/dashboard.php') !== false ? 'active' : ''; ?>">Home</a>
<a href="<?php echo e($base); ?>/consumer/browse.php" class="<?php echo strpos($current, '/consumer/browse.php') !== false ? 'active' : ''; ?>">Browse Products</a>
<a href="<?php echo e($base); ?>/consumer/orders.php" class="<?php echo strpos($current, '/consumer/orders.php') !== false ? 'active' : ''; ?>">My Orders</a>
<a href="<?php echo e($base); ?>/consumer/notifications.php" class="<?php echo strpos($current, '/consumer/notifications.php') !== false ? 'active' : ''; ?>">Notifications</a>

<a href="<?php echo e($base); ?>/logout.php" class="user-logout-link" title="Click to logout">
	<span class="user-icon">👤</span>
	<span class="user-name"><?php echo e($user['name']); ?></span>
</a>


