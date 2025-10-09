<?php include __DIR__ . '/partials/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
	<div class="hero-container">
		<div class="hero-content">
			<div class="hero-text">
				<h1 class="hero-title">Welcome to <?php echo e(APP_NAME); ?></h1>
				<p class="hero-subtitle">Connecting Farmers Directly with Consumers for Fresh, Local, and Fair Trade</p>
				<div class="hero-buttons">
					<?php if (!is_logged_in()) { ?>
						<a class="btn btn-primary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/signup.php">Register</a>
						<a class="btn btn-secondary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/login.php">Login</a>
					<?php } else { ?>
						<?php $dash = current_user()['role']==='farmer'?'farmer/dashboard.php':'consumer/dashboard.php'; ?>
						<a class="btn btn-primary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/<?php echo e($dash); ?>">Go to Dashboard</a>
					<?php } ?>
				</div>
			</div>
			<div class="hero-image">
				<div class="hero-illustration">
					🌾
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Features Section -->
<section class="features-section">
	<div class="container">
		<div class="section-header">
			<h2>Why Choose AgriLink?</h2>
			<p>Experience the future of agricultural commerce</p>
		</div>
		<div class="features-grid">
			<div class="feature-card">
				<div class="feature-icon">🌱</div>
				<h3>Fresh & Local</h3>
				<p>Get farm-fresh produce directly from local farmers, ensuring maximum freshness and nutritional value.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">🤝</div>
				<h3>Fair Trade</h3>
				<p>Support local farmers with fair pricing and transparent transactions that benefit everyone in the chain.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">🚚</div>
				<h3>Reliable Delivery</h3>
				<p>Timely and secure delivery of your orders with real-time tracking and quality assurance.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">💰</div>
				<h3>Competitive Prices</h3>
				<p>Access to wholesale prices without intermediaries, saving you money while supporting farmers.</p>
			</div>
		</div>
	</div>
</section>

<!-- Stats Section -->
<section class="stats-section">
	<div class="container">
		<div class="stats-grid">
			<div class="stat-item">
				<div class="stat-number">500+</div>
				<div class="stat-label">Happy Farmers</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">10K+</div>
				<div class="stat-label">Products Sold</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">50+</div>
				<div class="stat-label">Cities Covered</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">4.8★</div>
				<div class="stat-label">Customer Rating</div>
			</div>
		</div>
	</div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
	<div class="container">
		<div class="section-header">
			<h2>What Our Users Say</h2>
			<p>Real experiences from farmers and consumers</p>
		</div>
		<div class="testimonials-grid">
			<div class="testimonial-card">
				<div class="testimonial-content">
					<p>"AgriLink has transformed how I sell my produce. I get fair prices and direct access to consumers who appreciate fresh, local food."</p>
				</div>
				<div class="testimonial-author">
					<div class="author-avatar">👨‍🌾</div>
					<div class="author-info">
						<div class="author-name">Rajesh Kumar</div>
						<div class="author-role">Organic Farmer, Punjab</div>
					</div>
				</div>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-content">
					<p>"Finally, I can buy directly from farmers! The quality is amazing and I know exactly where my food comes from. Highly recommended!"</p>
				</div>
				<div class="testimonial-author">
					<div class="author-avatar">👩‍💼</div>
					<div class="author-info">
						<div class="author-name">Priya Sharma</div>
						<div class="author-role">Home Chef, Mumbai</div>
					</div>
				</div>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-content">
					<p>"As a restaurant owner, AgriLink helps me source fresh ingredients directly. The platform is easy to use and the delivery is reliable."</p>
				</div>
				<div class="testimonial-author">
					<div class="author-avatar">👨‍🍳</div>
					<div class="author-info">
						<div class="author-name">Amit Singh</div>
						<div class="author-role">Restaurant Owner, Delhi</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- CTA Section -->
<section class="cta-section">
	<div class="container">
		<div class="cta-content">
			<h2>Ready to Get Started?</h2>
			<p>Join thousands of farmers and consumers already using AgriLink</p>
			<?php if (!is_logged_in()) { ?>
				<a class="btn btn-primary btn-large" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/signup.php">Join AgriLink Today</a>
			<?php } ?>
		</div>
	</div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>


