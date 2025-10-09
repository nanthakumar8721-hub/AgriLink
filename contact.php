<?php include __DIR__ . '/partials/header.php'; ?>

<!-- Contact Hero Section -->
<section class="hero-section" style="padding: 6rem 0;">
	<div class="hero-container">
		<div class="hero-content" style="text-align: center; min-height: auto;">
			<div class="hero-text">
				<h1 class="hero-title">Contact Us</h1>
				<p class="hero-subtitle" style="max-width: 600px; margin: 0 auto;">
					Have questions? We're here to help you connect with fresh, local produce.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- Contact Section -->
<section class="features-section">
	<div class="container">
		<div class="features-grid" style="grid-template-columns: 1fr 1fr; gap: 4rem; max-width: 1000px; margin: 0 auto;">

			<!-- Contact Form -->
			<div class="feature-card" style="padding: 3rem;">
				<h3 style="text-align: center; margin-bottom: 2rem; color: var(--accent);">Send us a Message</h3>
				<form action="#" method="post" style="display: grid; gap: 1.5rem;">
					<div>
						<label for="name">Full Name</label>
						<input type="text" id="name" name="name" required placeholder="Your full name">
					</div>
					<div>
						<label for="email">Email Address</label>
						<input type="email" id="email" name="email" required placeholder="your.email@example.com">
					</div>
					<div>
						<label for="subject">Subject</label>
						<select id="subject" name="subject" required>
							<option value="">Select a topic</option>
							<option value="farmer">I'm a Farmer</option>
							<option value="consumer">I'm a Consumer</option>
							<option value="support">Technical Support</option>
							<option value="partnership">Partnership Inquiry</option>
							<option value="other">Other</option>
						</select>
					</div>
					<div>
						<label for="message">Message</label>
						<textarea id="message" name="message" rows="5" required placeholder="Tell us how we can help you..."></textarea>
					</div>
					<button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Send Message</button>
				</form>
			</div>

			<!-- Contact Information -->
			<div style="display: grid; gap: 2rem;">
				<div class="feature-card" style="text-align: center;">
					<div class="feature-icon" style="font-size: 3rem;">📧</div>
					<h3>Email Us</h3>
					<p style="color: var(--text); margin: 1rem 0;">support@agri-connect.com</p>
					<p style="color: var(--muted); font-size: 0.9rem;">We typically respond within 24 hours</p>
				</div>

				<div class="feature-card" style="text-align: center;">
					<div class="feature-icon" style="font-size: 3rem;">📞</div>
					<h3>Call Us</h3>
					<p style="color: var(--text); margin: 1rem 0;">+91 98765 43210</p>
					<p style="color: var(--muted); font-size: 0.9rem;">Mon-Fri: 9AM-6PM IST</p>
				</div>

				<div class="feature-card" style="text-align: center;">
					<div class="feature-icon" style="font-size: 3rem;">📍</div>
					<h3>Visit Us</h3>
					<p style="color: var(--text); margin: 1rem 0;">Mumbai, Maharashtra<br>India</p>
					<p style="color: var(--muted); font-size: 0.9rem;">Headquartered in the heart of India's agricultural innovation hub</p>
				</div>

				<div class="feature-card" style="text-align: center;">
					<div class="feature-icon" style="font-size: 3rem;">💬</div>
					<h3>Live Chat</h3>
					<p style="color: var(--text); margin: 1rem 0;">Available 24/7</p>
					<p style="color: var(--muted); font-size: 0.9rem;">Instant support for quick questions</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- FAQ Section -->
<section class="cta-section" style="background: var(--panel);">
	<div class="container">
		<div class="section-header">
			<h2>Frequently Asked Questions</h2>
			<p>Quick answers to common questions</p>
		</div>

		<div style="max-width: 800px; margin: 0 auto;">
			<div style="margin-bottom: 2rem;">
				<h4 style="color: var(--accent); margin-bottom: 0.5rem;">How do I get started as a farmer?</h4>
				<p style="color: var(--text); line-height: 1.6;">Simply sign up for a farmer account, complete your profile, and start listing your products. Our team will verify your account within 24-48 hours.</p>
			</div>

			<div style="margin-bottom: 2rem;">
				<h4 style="color: var(--accent); margin-bottom: 0.5rem;">How does pricing work?</h4>
				<p style="color: var(--text); line-height: 1.6;">You set your own prices for your products. We recommend competitive pricing that reflects the quality and freshness of your produce.</p>
			</div>

			<div style="margin-bottom: 2rem;">
				<h4 style="color: var(--accent); margin-bottom: 0.5rem;">What are the delivery options?</h4>
				<p style="color: var(--text); line-height: 1.6;">We partner with local delivery services to ensure your products reach customers fresh. Delivery costs are calculated based on distance and order size.</p>
			</div>

			<div style="margin-bottom: 2rem;">
				<h4 style="color: var(--accent); margin-bottom: 0.5rem;">Is there a fee for using AgriLink?</h4>
				<p style="color: var(--text); line-height: 1.6;">Basic account setup is free. We charge a small commission on successful sales to maintain and improve our platform.</p>
			</div>
		</div>
	</div>
</section>

<!-- Map Section (Placeholder) -->
<section class="features-section">
	<div class="container">
		<div class="section-header">
			<h2>Find Us</h2>
			<p>Our location and service areas</p>
		</div>

		<div style="background: var(--glass-bg); border: 1px solid rgba(34, 197, 94, 0.1); border-radius: 16px; padding: 3rem; text-align: center; max-width: 800px; margin: 0 auto;">
			<div style="font-size: 4rem; margin-bottom: 1rem;">🗺️</div>
			<h3 style="color: var(--accent); margin-bottom: 1rem;">Interactive Map Coming Soon</h3>
			<p style="color: var(--text); font-size: 1.1rem; line-height: 1.6;">
				We're currently serving farmers and consumers across major cities in India including Mumbai, Delhi, Bangalore, Chennai, and Pune.
				Our network is rapidly expanding to bring fresh, local produce to more communities.
			</p>
		</div>
	</div>
</section>

<!-- CTA Section -->
<section class="cta-section">
	<div class="container">
		<div class="cta-content">
			<h2>Ready to Get Started?</h2>
			<p>Join thousands of farmers and consumers already using AgriLink for fresh, local produce.</p>
			<?php if (!is_logged_in()) { ?>
				<a class="btn btn-primary btn-large" href="<?php echo e(BASE_URL); ?>/signup.php">Join AgriLink Today</a>
			<?php } ?>
		</div>
	</div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>