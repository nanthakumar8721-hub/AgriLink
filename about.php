<?php include __DIR__ . '/partials/header.php'; ?>

<!-- About Hero Section -->
<section class="hero-section" style="padding: 6rem 0;">
	<div class="hero-container">
		<div class="hero-content" style="text-align: center; min-height: auto;">
			<div class="hero-text">
				<h1 class="hero-title">About AgriLink</h1>
				<p class="hero-subtitle" style="max-width: 800px; margin: 0 auto;">
					Connecting farmers and consumers for a sustainable future in agriculture
				</p>
			</div>
		</div>
	</div>
</section>

<!-- Mission Section -->
<section class="features-section">
	<div class="container">
		<div class="section-header">
			<h2>Our Mission</h2>
			<p>Building a sustainable agricultural ecosystem</p>
		</div>
		<div class="features-grid">
			<div class="feature-card">
				<div class="feature-icon">🌱</div>
				<h3>Sustainable Farming</h3>
				<p>Supporting farmers in adopting sustainable practices that protect our environment while ensuring food security for future generations.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">🤝</div>
				<h3>Fair Trade</h3>
				<p>Creating direct connections between farmers and consumers to eliminate intermediaries and ensure fair compensation for agricultural producers.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">🌍</div>
				<h3>Local Economy</h3>
				<p>Strengthening local economies by keeping agricultural dollars within communities and supporting regional food systems.</p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">🍎</div>
				<h3>Fresh Produce</h3>
				<p>Delivering the freshest, highest quality produce directly from farm to table, reducing food miles and carbon footprint.</p>
			</div>
		</div>
	</div>
</section>

<!-- Story Section -->
<section class="cta-section" style="background: var(--panel);">
	<div class="container">
		<div class="section-header">
			<h2>Our Story</h2>
			<p>How AgriLink came to be</p>
		</div>
		<div style="max-width: 800px; margin: 0 auto; text-align: center;">
			<p style="font-size: 1.1rem; line-height: 1.8; color: var(--text); margin-bottom: 2rem;">
				AgriLink was born from a simple observation: the disconnect between farmers and consumers was harming both parties.
				Farmers struggled to get fair prices for their hard work, while consumers paid more for produce that traveled thousands of miles.
			</p>
			<p style="font-size: 1.1rem; line-height: 1.8; color: var(--text); margin-bottom: 2rem;">
				We believe in a world where technology brings people closer to their food sources, where farmers are valued for their expertise,
				and where consumers have access to nutritious, locally-grown produce at fair prices.
			</p>
			<p style="font-size: 1.1rem; line-height: 1.8; color: var(--text);">
				Today, AgriLink serves thousands of farmers and consumers across India, creating a more sustainable and equitable food system.
			</p>
		</div>
	</div>
</section>

<!-- Team Section -->
<section class="features-section">
	<div class="container">
		<div class="section-header">
			<h2>Meet Our Team</h2>
			<p>The people behind AgriLink</p>
		</div>
		<div class="features-grid">
			<div class="feature-card" style="text-align: center;">
				<div class="feature-icon" style="font-size: 4rem;">👨‍💼</div>
				<h3>Rajesh Kumar</h3>
				<p style="color: var(--muted); font-size: 0.9rem;">Founder & CEO</p>
				<p>Former agricultural economist with 15+ years experience in rural development.</p>
			</div>
			<div class="feature-card" style="text-align: center;">
				<div class="feature-icon" style="font-size: 4rem;">👩‍💻</div>
				<h3>Priya Sharma</h3>
				<p style="color: var(--muted); font-size: 0.9rem;">CTO</p>
				<p>Technology expert focused on building scalable platforms for social impact.</p>
			</div>
			<div class="feature-card" style="text-align: center;">
				<div class="feature-icon" style="font-size: 4rem;">👨‍🌾</div>
				<h3>Amit Singh</h3>
				<p style="color: var(--muted); font-size: 0.9rem;">Head of Farmer Relations</p>
				<p>Third-generation farmer ensuring our platform serves farmers' real needs.</p>
			</div>
			<div class="feature-card" style="text-align: center;">
				<div class="feature-icon" style="font-size: 4rem;">👩‍🔬</div>
				<h3>Dr. Meera Patel</h3>
				<p style="color: var(--muted); font-size: 0.9rem;">Agricultural Advisor</p>
				<p>PhD in Sustainable Agriculture, guiding our quality and sustainability standards.</p>
			</div>
		</div>
	</div>
</section>

<!-- Impact Stats -->
<section class="stats-section">
	<div class="container">
		<div class="stats-grid">
			<div class="stat-item">
				<div class="stat-number">500+</div>
				<div class="stat-label">Active Farmers</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">10K+</div>
				<div class="stat-label">Products Sold</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">50+</div>
				<div class="stat-label">Cities Served</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">4.8★</div>
				<div class="stat-label">Average Rating</div>
			</div>
		</div>
	</div>
</section>

<!-- CTA Section -->
<section class="cta-section">
	<div class="container">
		<div class="cta-content">
			<h2>Join the AgriLink Community</h2>
			<p>Whether you're a farmer or a consumer, be part of the sustainable agriculture revolution.</p>
			<?php if (!is_logged_in()) { ?>
				<a class="btn btn-primary btn-large" href="<?php echo e(BASE_URL); ?>/signup.php">Get Started Today</a>
			<?php } ?>
		</div>
	</div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>