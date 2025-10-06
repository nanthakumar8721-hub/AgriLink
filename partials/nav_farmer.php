<?php
$base = rtrim(BASE_URL, '/');
$current = $_SERVER['SCRIPT_NAME'] ?? '';
$user = current_user();
?>
<a href="<?php echo e($base); ?>/farmer/dashboard.php" class="<?php echo strpos($current, '/farmer/dashboard.php') !== false ? 'active' : ''; ?>">Home</a>
<a href="<?php echo e($base); ?>/farmer/products.php" class="<?php echo strpos($current, '/farmer/products.php') !== false ? 'active' : ''; ?>">My Products</a>
<a href="<?php echo e($base); ?>/farmer/orders.php" class="<?php echo strpos($current, '/farmer/orders.php') !== false ? 'active' : ''; ?>">My Orders</a>
<a href="<?php echo e($base); ?>/farmer/notifications.php" class="<?php echo strpos($current, '/farmer/notifications.php') !== false ? 'active' : ''; ?>">Notifications</a>

<a href="<?php echo e($base); ?>/logout.php" class="user-logout-link" title="Click to logout">
	<span class="user-icon">👤</span>
	<span class="user-name"><?php echo e($user['name']); ?></span>
</a>


