	</div>
</div>
<footer class="footer">
	<div class="footer-content">
		<div class="footer-grid">
			<div class="footer-section">
				<div class="footer-logo">
					<span class="logo-icon">🌾</span>
					<strong><?php echo e(APP_NAME); ?></strong>
				</div>
				<p class="footer-description">
					Connecting farmers directly with consumers for fresh, local, and fair agricultural products.
				</p>
				<div class="footer-social">
					<a href="#" class="social-link" aria-label="Facebook">📘</a>
					<a href="#" class="social-link" aria-label="Twitter">🐦</a>
					<a href="#" class="social-link" aria-label="Instagram">📷</a>
					<a href="#" class="social-link" aria-label="LinkedIn">💼</a>
				</div>
			</div>

			<div class="footer-section">
				<h4>Quick Links</h4>
				<ul class="footer-links">
					<li><a href="<?php echo e(BASE_URL); ?>/index.php">Home</a></li>
					<li><a href="<?php echo e(BASE_URL); ?>/about.php">About Us</a></li>
					<li><a href="<?php echo e(BASE_URL); ?>/contact.php">Contact</a></li>
					<li><a href="<?php echo e(BASE_URL); ?>/signup.php">Join as Farmer</a></li>
					<li><a href="<?php echo e(BASE_URL); ?>/signup.php">Join as Consumer</a></li>
				</ul>
			</div>

			<div class="footer-section">
				<h4>Support</h4>
				<ul class="footer-links">
					<li><a href="#help">Help Center</a></li>
					<li><a href="#faq">FAQ</a></li>
					<li><a href="#contact">Contact Us</a></li>
					<li><a href="#privacy">Privacy Policy</a></li>
					<li><a href="#terms">Terms of Service</a></li>
				</ul>
			</div>

			<div class="footer-section">
				<h4>Contact Info</h4>
				<div class="contact-info">
					<p><span class="contact-icon">📧</span> support@agri-connect.com</p>
					<p><span class="contact-icon">📞</span> +91 98765 43210</p>
					<p><span class="contact-icon">📍</span> Mumbai, Maharashtra, India</p>
					<p><span class="contact-icon">🕒</span> Mon-Fri: 9AM-6PM IST</p>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<p class="footer-copyright">
				&copy; <?php echo date('Y'); ?> <?php echo e(APP_NAME); ?>. All Rights Reserved.
			</p>
			<p class="footer-tagline">
				Made with ❤️ for sustainable agriculture
			</p>
		</div>
	</div>
</footer>
<script src="<?php echo rtrim(e(BASE_URL), '/'); ?>/assets/js/app.js"></script>
</body>
</html>


