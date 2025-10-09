<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo e(APP_NAME); ?> - Connecting Farmers with Consumers</title>
	<meta name="description" content="AgriLink connects local farmers directly with consumers for fresh, local, and fair agricultural products. Join our platform for sustainable farming and quality produce.">
	<meta name="keywords" content="agriculture, farmers, consumers, fresh produce, local farming, sustainable agriculture, farm to table">
	<meta name="author" content="AgriLink Team">
	<meta name="robots" content="index, follow">
	<meta property="og:title" content="<?php echo e(APP_NAME); ?> - Connecting Farmers with Consumers">
	<meta property="og:description" content="Direct farm-to-consumer marketplace for fresh, local agricultural products.">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo e(BASE_URL); ?>">
	<meta property="og:image" content="<?php echo e(BASE_URL); ?>/assets/images/og-image.jpg">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo e(APP_NAME); ?> - Connecting Farmers with Consumers">
	<meta name="twitter:description" content="Direct farm-to-consumer marketplace for fresh, local agricultural products.">
	<link rel="canonical" href="<?php echo e(BASE_URL); ?>">
	<link rel="icon" type="image/x-icon" href="<?php echo e(BASE_URL); ?>/favicon.ico">
	<link rel="stylesheet" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar">
	<div class="navbar-container">
		<div class="navbar-brand">
			<a href="<?php echo e(BASE_URL); ?>/index.php">
				<span class="logo-icon">🌾</span>
				<strong><?php echo e(APP_NAME); ?></strong>
			</a>
		</div>
		
		<nav class="nav-menu" id="navMenu">
			<?php
			$user = current_user();
			$current = $_SERVER['SCRIPT_NAME'] ?? '';
			if ($user && $user['role'] === 'farmer') {
				include __DIR__ . '/nav_farmer.php';
			} elseif ($user && $user['role'] === 'consumer') {
				include __DIR__ . '/nav_consumer.php';
			}
			?>
		</nav>

		<?php if (!$user) { ?>
		<div class="navbar-right">
			<div class="nav-auth">
				<a href="<?php echo e(BASE_URL); ?>/login.php" class="nav-item <?php echo strpos($current, '/login.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🔐</span>
					<span class="nav-text">Login</span>
				</a>
				<a href="<?php echo e(BASE_URL); ?>/signup.php" class="btn btn-primary nav-signup <?php echo strpos($current, '/signup.php') !== false ? 'active' : ''; ?>">
					<span class="nav-text">Register</span>
				</a>
			</div>
		</div>
		<?php } ?>
		
		<!-- Mobile menu toggle -->
		<button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu">
			<span></span>
			<span></span>
			<span></span>
		</button>
	</div>

	<!-- Mobile Menu Overlay -->
	<div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

	<!-- Mobile Menu -->
	<div class="mobile-menu" id="mobileMenu">
		<div class="mobile-menu-header">
			<div class="navbar-brand">
				<a href="<?php echo e(BASE_URL); ?>/index.php">
					<span class="logo-icon">🌾</span>
					<strong><?php echo e(APP_NAME); ?></strong>
				</a>
			</div>
			<button class="mobile-menu-close" id="mobileMenuClose" aria-label="Close menu">
				✕
			</button>
		</div>

		<div class="mobile-menu-content">
			<?php
			$user = current_user();
			$current = $_SERVER['SCRIPT_NAME'] ?? '';
			if ($user && $user['role'] === 'farmer') {
				// Farmer navigation items
			?>
				<a href="<?php echo e($base); ?>/farmer/dashboard.php" class="mobile-nav-item <?php echo strpos($current, '/farmer/dashboard.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🏠</span>
					<span class="nav-text">Dashboard</span>
				</a>

				<a href="<?php echo e($base); ?>/farmer/products.php" class="mobile-nav-item <?php echo strpos($current, '/farmer/products.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">📦</span>
					<span class="nav-text">Products</span>
				</a>

				<a href="<?php echo e($base); ?>/consumer/browse.php" class="mobile-nav-item <?php echo strpos($current, '/consumer/browse.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🛒</span>
					<span class="nav-text">Marketplace</span>
				</a>

				<a href="<?php echo e($base); ?>/farmer/orders.php" class="mobile-nav-item <?php echo strpos($current, '/farmer/orders.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">📋</span>
					<span class="nav-text">Orders</span>
				</a>

				<a href="<?php echo e($base); ?>/farmer/notifications.php" class="mobile-nav-item <?php echo strpos($current, '/farmer/notifications.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🔔</span>
					<span class="nav-text">Notifications</span>
				</a>
			<?php
			} elseif ($user && $user['role'] === 'consumer') {
				// Consumer navigation items
			?>
				<a href="<?php echo e($base); ?>/consumer/dashboard.php" class="mobile-nav-item <?php echo strpos($current, '/consumer/dashboard.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🏠</span>
					<span class="nav-text">Dashboard</span>
				</a>

				<a href="<?php echo e($base); ?>/consumer/browse.php" class="mobile-nav-item <?php echo strpos($current, '/consumer/browse.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🛒</span>
					<span class="nav-text">Marketplace</span>
				</a>

				<a href="<?php echo e($base); ?>/consumer/orders.php" class="mobile-nav-item <?php echo strpos($current, '/consumer/orders.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">📋</span>
					<span class="nav-text">My Orders</span>
				</a>

				<a href="<?php echo e($base); ?>/consumer/notifications.php" class="mobile-nav-item <?php echo strpos($current, '/consumer/notifications.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🔔</span>
					<span class="nav-text">Notifications</span>
				</a>
			<?php
			} else {
				// Guest navigation items
			?>
				<a href="<?php echo e(BASE_URL); ?>/index.php" class="mobile-nav-item <?php echo strpos($current, '/index.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">🏠</span>
					<span class="nav-text">Home</span>
				</a>

				<a href="<?php echo e(BASE_URL); ?>/about.php" class="mobile-nav-item <?php echo strpos($current, '/about.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">ℹ️</span>
					<span class="nav-text">About</span>
				</a>

				<a href="<?php echo e(BASE_URL); ?>/contact.php" class="mobile-nav-item <?php echo strpos($current, '/contact.php') !== false ? 'active' : ''; ?>">
					<span class="nav-icon">📞</span>
					<span class="nav-text">Contact</span>
				</a>

				<div class="nav-auth">
					<a href="<?php echo e(BASE_URL); ?>/login.php" class="mobile-nav-item <?php echo strpos($current, '/login.php') !== false ? 'active' : ''; ?>">
						<span class="nav-icon">🔐</span>
						<span class="nav-text">Login</span>
					</a>
					<a href="<?php echo e(BASE_URL); ?>/signup.php" class="btn btn-primary nav-signup <?php echo strpos($current, '/signup.php') !== false ? 'active' : ''; ?>">
						<span class="nav-text">Register</span>
					</a>
				</div>
			<?php } ?>

			<?php if ($user) { ?>
				<!-- Mobile User Profile Section -->
				<div class="mobile-user-profile">
					<div class="mobile-user-section">
						<div class="mobile-user-avatar">
							<span class="user-icon"><?php echo $user['role'] === 'farmer' ? '👨‍🌾' : '👤'; ?></span>
						</div>
						<div class="mobile-user-info">
							<span class="mobile-user-name"><?php echo e($user['name']); ?></span>
							<span class="mobile-user-role"><?php echo ucfirst($user['role']); ?></span>
						</div>
					</div>
					<a href="<?php echo e(BASE_URL); ?>/logout.php" class="mobile-logout-btn">
						<span class="logout-icon">🚪</span>
						<span>Logout</span>
					</a>
				</div>
			<?php } ?>
		</div>
	</div>
</nav>
<div class="main-content">
	<div class="container">
	<?php if ($flash = get_flash()) { ?>
		<div class="flash <?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
	<?php } ?>


