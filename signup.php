<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) {
		set_flash('danger', 'Invalid request.');
		redirect('signup.php');
	}
	$name = trim($_POST['name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$password = (string)($_POST['password'] ?? '');
	$address = trim($_POST['address'] ?? '');
	$phone = trim($_POST['phone'] ?? '');
	$role = $_POST['role'] === 'farmer' ? 'farmer' : 'consumer';
	
	// Validation
	$errors = [];
	if (!$name || !$email || !$password) {
		$errors[] = 'All fields are required.';
	}
	if (strlen($password) < 6) {
		$errors[] = 'Password must be at least 6 characters long.';
	}
	if (strlen($phone) !== 10 || !ctype_digit($phone)) {
		$errors[] = 'Phone number must be exactly 10 digits.';
	}
	
	if (!empty($errors)) {
		set_flash('warning', implode(' ', $errors));
		redirect('signup.php');
	}
	
	if (signup_user($name, $email, $password, $role, $address, $phone)) {
		set_flash('success', 'Account created. Please login.');
		redirect('login.php');
	}
	set_flash('danger', 'Email already registered or error occurred.');
	redirect('signup.php');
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
			<h2>Create Your Account</h2>
			<p>Join AgriLink to connect farmers and consumers</p>
		</div>
		
		<?php if (has_flash()): ?>
			<div class="flash <?php echo get_flash_type(); ?>">
				<?php echo get_flash_message(); ?>
			</div>
		<?php endif; ?>
		
		<form method="post" id="signupForm" class="login-form" novalidate>
			<?php echo csrf_input(); ?>
			
			<div class="login-form-group">
				<label for="name">Full Name</label>
				<input type="text" name="name" id="name" required placeholder="Enter your full name">
			</div>
			
			<div class="login-form-group">
				<label for="email">Email Address</label>
				<input type="email" name="email" id="email" required placeholder="Enter your email address">
			</div>
			
			<div class="login-form-group">
				<label for="password">Password <span class="field-hint">(min 6 characters)</span></label>
				<input type="password" name="password" id="password" required minlength="6" maxlength="50" placeholder="Create a strong password">
				<div class="password-strength" id="passwordStrength"></div>
			</div>
			
			<div class="login-form-group">
				<label for="phone">Phone Number <span class="field-hint">(10 digits)</span></label>
				<input type="tel" name="phone" id="phone" placeholder="9876543210" pattern="[0-9]{10}" maxlength="10" required>
			</div>
			
			<div class="login-form-group">
				<label for="address">Address</label>
				<textarea name="address" id="address" rows="3" placeholder="Enter your full address for delivery" style="resize: vertical; min-height: 80px;"></textarea>
			</div>
			
			<div class="login-form-group">
				<label for="role">I am a</label>
				<select name="role" id="role">
					<option value="consumer">Consumer</option>
					<option value="farmer">Farmer</option>
				</select>
			</div>
			
			<div class="login-form-actions">
				<button class="login-btn" type="submit">Create Account</button>
			</div>
		</form>
		
		<div class="login-footer">
			<p>Already have an account? <a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/login.php">Login here</a></p>
		</div>
	</div>
</div>

<script>
// Enhanced form validation and user experience
document.addEventListener('DOMContentLoaded', function() {
	const form = document.getElementById('signupForm');
	const nameInput = document.getElementById('name');
	const emailInput = document.getElementById('email');
	const passwordInput = document.getElementById('password');
	const phoneInput = document.getElementById('phone');
	const addressInput = document.getElementById('address');
	const roleInput = document.getElementById('role');
	const submitBtn = document.querySelector('.login-btn');
	const passwordStrength = document.getElementById('passwordStrength');
	
	// Real-time validation
	function validateEmail(email) {
		const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		return re.test(email);
	}
	
	function validatePhone(phone) {
		return /^\d{10}$/.test(phone);
	}
	
	function checkPasswordStrength(password) {
		let strength = 0;
		let feedback = '';
		
		if (password.length >= 6) strength++;
		if (password.length >= 8) strength++;
		if (/[a-z]/.test(password)) strength++;
		if (/[A-Z]/.test(password)) strength++;
		if (/[0-9]/.test(password)) strength++;
		if (/[^A-Za-z0-9]/.test(password)) strength++;
		
		if (strength < 3) {
			feedback = '<span class="weak">Weak</span>';
		} else if (strength < 5) {
			feedback = '<span class="medium">Medium</span>';
		} else {
			feedback = '<span class="strong">Strong</span>';
		}
		
		return { strength, feedback };
	}
	
	function updateFieldValidation(input, isValid) {
		input.classList.remove('valid', 'invalid');
		if (input.value.trim() !== '') {
			input.classList.add(isValid ? 'valid' : 'invalid');
		}
	}
	
	// Name validation
	nameInput.addEventListener('input', function() {
		const isValid = this.value.trim().length >= 2;
		updateFieldValidation(this, isValid);
	});
	
	// Email validation
	emailInput.addEventListener('input', function() {
		const isValid = validateEmail(this.value);
		updateFieldValidation(this, isValid);
	});
	
	// Password validation and strength
	passwordInput.addEventListener('input', function() {
		const isValid = this.value.length >= 6;
		updateFieldValidation(this, isValid);
		
		if (this.value.length > 0) {
			const { feedback } = checkPasswordStrength(this.value);
			passwordStrength.innerHTML = feedback;
		} else {
			passwordStrength.innerHTML = '';
		}
	});
	
	// Phone validation
	phoneInput.addEventListener('input', function() {
		const isValid = validatePhone(this.value);
		updateFieldValidation(this, isValid);
	});
	
	// Address validation
	addressInput.addEventListener('input', function() {
		const isValid = this.value.trim().length >= 10;
		updateFieldValidation(this, isValid);
	});
	
	// Form submission with loading state
	form.addEventListener('submit', function(e) {
		const name = nameInput.value.trim();
		const email = emailInput.value.trim();
		const password = passwordInput.value;
		const phone = phoneInput.value;
		const address = addressInput.value.trim();
		
		let hasErrors = false;
		
		if (name.length < 2) {
			nameInput.classList.add('invalid');
			hasErrors = true;
		}
		
		if (!validateEmail(email)) {
			emailInput.classList.add('invalid');
			hasErrors = true;
		}
		
		if (password.length < 6) {
			passwordInput.classList.add('invalid');
			hasErrors = true;
		}
		
		if (!validatePhone(phone)) {
			phoneInput.classList.add('invalid');
			hasErrors = true;
		}
		
		if (address.length < 10) {
			addressInput.classList.add('invalid');
			hasErrors = true;
		}
		
		if (hasErrors) {
			e.preventDefault();
			// Focus on first invalid field
			const firstInvalid = form.querySelector('.invalid');
			if (firstInvalid) firstInvalid.focus();
			return;
		}
		
		// Add loading state
		submitBtn.classList.add('loading');
		submitBtn.textContent = 'Creating Account...';
	});
	
	// Focus effects
	[nameInput, emailInput, passwordInput, phoneInput, addressInput, roleInput].forEach(input => {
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


