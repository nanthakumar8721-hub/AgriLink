<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) {
		set_flash('danger', 'Invalid request.');
		redirect('consumer_login.php');
	}
	$email = trim($_POST['email'] ?? '');
	$password = (string)($_POST['password'] ?? '');
	
	// Validation
	if (strlen($password) < 6) {
		set_flash('warning', 'Password must be at least 6 characters long.');
		redirect('consumer_login.php');
	}
	
	if (login_user($email, $password)) {
		$user = current_user();
		if ($user['role'] !== 'consumer') {
			set_flash('danger', 'This login is for consumers only.');
			logout_user();
			redirect('consumer_login.php');
		}
		redirect_to_dashboard();
	} else {
		set_flash('danger', 'Invalid email or password.');
		redirect('consumer_login.php');
	}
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
			<h2>Welcome Back, Consumer</h2>
			<p>Sign in to discover fresh produce and support local farmers</p>
		</div>
		
		<?php if (has_flash()): ?>
			<div class="flash <?php echo get_flash_type(); ?>">
				<?php echo get_flash_message(); ?>
			</div>
		<?php endif; ?>
		
		<form method="post" id="loginForm" class="login-form" novalidate>
			<?php echo csrf_input(); ?>
			
			<div class="login-form-group">
				<label for="email">Email Address</label>
				<input type="email" name="email" id="email" required placeholder="Enter your email address">
			</div>
			
			<div class="login-form-group">
				<label for="password">Password <span class="field-hint">(min 6 characters)</span></label>
				<input type="password" name="password" id="password" required minlength="6" maxlength="50" placeholder="Enter your password">
				<a href="forgot_password.php" class="forgot-password-link">Forgot Password?</a>
			</div>

			<div class="login-form-actions">
				<button class="login-btn" type="submit">Sign In as Consumer</button>
			</div>
		</form>
		
		<div class="login-footer">
			<p>Don't have an account? <a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer_signup.php">Sign up as Consumer</a></p>
			<p>Want to sell? <a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/farmer_login.php">Farmer Login</a></p>
		</div>
	</div>
</div>

<script>
// Enhanced form validation and user experience
document.addEventListener('DOMContentLoaded', function() {
	const form = document.getElementById('loginForm');
	const emailInput = document.getElementById('email');
	const passwordInput = document.getElementById('password');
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
	
	passwordInput.addEventListener('input', function() {
		const isValid = this.value.length >= 6;
		updateFieldValidation(this, isValid);
	});
	
	// Form submission with loading state
	form.addEventListener('submit', function(e) {
		const email = emailInput.value.trim();
		const password = passwordInput.value;
		
		if (!validateEmail(email)) {
			e.preventDefault();
			emailInput.classList.add('invalid');
			emailInput.focus();
			return;
		}
		
		if (password.length < 6) {
			e.preventDefault();
			passwordInput.classList.add('invalid');
			passwordInput.focus();
			return;
		}
		
		// Add loading state
		submitBtn.classList.add('loading');
		submitBtn.textContent = 'Signing In...';
	});
	
	// Focus effects
	[emailInput, passwordInput].forEach(input => {
		input.addEventListener('focus', function() {
			this.parentElement.classList.add('focused');
		});
		
		input.addEventListener('blur', function() {
			this.parentElement.classList.remove('focused');
		});
	});
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>