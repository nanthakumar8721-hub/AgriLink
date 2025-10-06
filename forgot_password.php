<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) {
		set_flash('danger', 'Invalid request.');
		redirect('forgot_password.php');
	}
	$email = trim($_POST['email'] ?? '');
	
	if (forgot_password($email)) {
		set_flash('success', 'Password reset link has been sent to your email address. Please check your inbox and follow the instructions.');
	} else {
		set_flash('danger', 'Email not found. Please check your email address and try again.');
	}
	redirect('forgot_password.php');
}

include __DIR__ . '/partials/header.php';
?>
<!-- Auth Module Background -->
<div class="consumer-module-bg module-bg-loading"></div>

<div class="login-page">
	<div class="login-container" style="background: var(--panel); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 4px 6px var(--shadow);">
		<div class="login-header">
			<div class="login-logo">
				<span class="login-logo-icon">🌾</span>
				<h1>AgriLink</h1>
			</div>
			<h2>Forgot Password</h2>
			<p>Enter your email address to reset your password</p>
		</div>
		
		<?php if (has_flash()): ?>
			<div class="flash <?php echo get_flash_type(); ?>">
				<?php echo get_flash_message(); ?>
			</div>
		<?php endif; ?>
		
		<form method="post" id="forgotForm" class="login-form" novalidate>
			<?php echo csrf_input(); ?>
			
			<div class="login-form-group">
				<label for="email">Email Address</label>
				<input type="email" name="email" id="email" required placeholder="Enter your email address">
			</div>
			
			<div class="login-form-actions">
				<button class="login-btn" type="submit">Send Reset Link</button>
			</div>
		</form>
		
		<div class="login-footer">
			<p>Remember your password? <a href="login.php">Back to Login</a></p>
			<?php if (has_flash() && get_flash_type() === 'success'): ?>
				<p style="margin-top: 1rem; font-size: 0.9rem; color: var(--muted);">Didn't receive the email? Check your spam folder or <a href="forgot_password.php">try again</a></p>
			<?php endif; ?>
		</div>
	</div>
</div>

<script>
// Enhanced form validation and user experience
document.addEventListener('DOMContentLoaded', function() {
	const form = document.getElementById('forgotForm');
	const emailInput = document.getElementById('email');
	const submitBtn = document.querySelector('.login-btn');
	
	// Real-time validation
	function validateEmail(email) {
		const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		return re.test(email);
	}
	
	function updateFieldValidation(input, isValid) {
		input.classList.remove('valid', 'invalid');
		if (input.value.trim() !== '') {
			input.classList.add(isValid ? 'valid' : 'invalid');
		}
	}
	
	emailInput.addEventListener('input', function() {
		const isValid = validateEmail(this.value);
		updateFieldValidation(this, isValid);
	});
	
	// Form submission with loading state
	form.addEventListener('submit', function(e) {
		const email = emailInput.value.trim();
		
		if (!validateEmail(email)) {
			e.preventDefault();
			emailInput.classList.add('invalid');
			emailInput.focus();
			return;
		}
		
		// Add loading state
		submitBtn.classList.add('loading');
		submitBtn.textContent = 'Sending...';
	});
	
	// Focus effects
	emailInput.addEventListener('focus', function() {
		this.parentElement.classList.add('focused');
	});
	
	emailInput.addEventListener('blur', function() {
		this.parentElement.classList.remove('focused');
	});
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>