<?php include __DIR__ . '/partials/header.php'; ?>
<div class="home-container">
	<div class="home-dashboard">
		<div class="card">
			<div class="welcome-heading">
				<h2>Welcome to <?php echo e(APP_NAME); ?></h2>
			</div>
			<p>Connect farmers directly with consumers. Fresh, local, and fair.</p>
			<?php if (!is_logged_in()) { ?>
				<p>
					<a class="btn" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/signup.php">Get Started</a>
					<a class="btn btn-secondary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/login.php">Login</a>
				</p>
			<?php } else { ?>
				<?php $dash = current_user()['role']==='farmer'?'farmer/dashboard.php':'customer/dashboard.php'; ?>
				<p><a class="btn" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/<?php echo e($dash); ?>">Go to Dashboard</a></p>
			<?php } ?>
		</div>
	</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>


