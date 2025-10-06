<?php
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo e(APP_NAME); ?></title>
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
		
		<div class="nav-menu" id="navMenu">
			<?php $user = current_user(); if ($user && $user['role'] === 'farmer') { include __DIR__ . '/nav_farmer.php'; } elseif ($user && $user['role'] === 'consumer') { include __DIR__ . '/nav_consumer.php'; } else { ?>
				<a href="<?php echo e(BASE_URL); ?>/login.php">Login</a>
				<a href="<?php echo e(BASE_URL); ?>/signup.php">Signup</a>
			<?php } ?>
		</div>
		
		<!-- Mobile menu toggle -->
		<button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu">
			<span></span>
			<span></span>
			<span></span>
		</button>
	</div>
</nav>
<div class="main-content">
	<div class="container">
	<?php if ($flash = get_flash()) { ?>
		<div class="flash <?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
	<?php } ?>


