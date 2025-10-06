<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';

$token = $_GET['token'] ?? '';
$user = null;
$tokenValid = false;

if ($token) {
	$pdo = get_pdo();
	$stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1');
	$stmt->execute([$token]);
	$user = $stmt->fetch();
	$tokenValid = $user !== false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValid) {
	if (!verify_csrf($_POST['csrf_token'] ?? '')) {
		set_flash('danger', 'Invalid request.');
		redirect('reset_password.php?token=' . urlencode($token));
	}

	$newPassword = trim($_POST['password'] ?? '');
	$confirmPassword = trim($_POST['confirm_password'] ?? '');

	// Validation
	if (strlen($newPassword) < 6) {
		set_flash('warning', 'Password must be at least 6 characters long.');
		redirect('reset_password.php?token=' . urlencode($token));
	}

	if ($newPassword !== $confirmPassword) {
		set_flash('danger', 'Passwords do not match.');
		redirect('reset_password.php?token=' . urlencode($token));
	}

	// Update password and clear reset token
	$hash = password_hash($newPassword, PASSWORD_DEFAULT);
	$pdo = get_pdo();
	$stmt = $pdo->prepare('UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
	$stmt->execute([$hash, $user['id']]);

	set_flash('success', 'Password has been reset successfully. You can now log in with your new password.');
	redirect('login.php');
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
			<h2>Reset Password</h2>
			<?php if ($tokenValid): ?>
				<p>Enter your new password below</p>
			<?php else: ?>
				<p>Invalid or expired reset link</p>
			<?php endif; ?>
		</div>

		<?php if (has_flash()): ?>
			<div class="flash <?php echo get_flash_type(); ?>">
				<?php echo get_flash_message(); ?>
			</div>
		<?php endif; ?>

		<?php if ($tokenValid): ?>
			<form method="post" id="resetForm" class="login-form" novalidate>
				<?php echo csrf_input(); ?>
				<input type="hidden" name="token" value="<?php echo e($token); ?>">

				<div class="login-form-group">
					<label for="password">New Password</label>
					<input type="password" name="password" id="password" required minlength="6" maxlength="50" placeholder="Enter new password">
				</div>

				<div class="login-form-group">
					<label for="confirm_password">Confirm New Password</label>
					<input type="password" name="confirm_password" id="confirm_password" required minlength="6" maxlength="50" placeholder="Confirm new password">
				</div>

				<div class="login-form-actions">
					<button class="login-btn" type="submit">Reset Password</button>
				</div>
			</form>
		<?php else: ?>
			<div class="login-form-actions">
				<a href="forgot_password.php" class="login-btn" style="display: inline-block; text-align: center; text-decoration: none;">Request New Reset Link</a>
			</div>
		<?php endif; ?>

		<div class="login-footer">
			<p>Remember your password? <a href="login.php">Back to Login</a></p>
		</div>
	</div>
</div>

<script>
// Enhanced form validation and user experience
document.addEventListener('DOMContentLoaded', function() {
	<?php if ($tokenValid): ?>
	const form = document.getElementById('resetForm');
	const passwordInput = document.getElementById('password');
	const confirmInput = document.getElementById('confirm_password');
	const submitBtn = document.querySelector('.login-btn');

	// Real-time validation
	function validatePassword(password) {
		return password.length >= 6;
	}

	function validateConfirmPassword(password, confirm) {
		return password === confirm && confirm.length >= 6;
	}

	function updateFieldValidation(input, isValid) {
		input.classList.remove('valid', 'invalid');
		if (input.value.trim() !== '') {
			input.classList.add(isValid ? 'valid' : 'invalid');
		}
	}

	passwordInput.addEventListener('input', function() {
		const isValid = validatePassword(this.value);
		updateFieldValidation(this, isValid);

		// Also validate confirm password if it has value
		if (confirmInput.value.trim() !== '') {
			const confirmValid = validateConfirmPassword(this.value, confirmInput.value);
			updateFieldValidation(confirmInput, confirmValid);
		}
	});

	confirmInput.addEventListener('input', function() {
		const isValid = validateConfirmPassword(passwordInput.value, this.value);
		updateFieldValidation(this, isValid);
	});

	// Form submission with loading state
	form.addEventListener('submit', function(e) {
		const password = passwordInput.value;
		const confirm = confirmInput.value;

		if (!validatePassword(password)) {
			e.preventDefault();
			passwordInput.classList.add('invalid');
			passwordInput.focus();
			return;
		}

		if (!validateConfirmPassword(password, confirm)) {
			e.preventDefault();
			confirmInput.classList.add('invalid');
			confirmInput.focus();
			return;
		}

		// Add loading state
		submitBtn.classList.add('loading');
		submitBtn.textContent = 'Resetting...';
	});

	// Focus effects
	[passwordInput, confirmInput].forEach(input => {
		input.addEventListener('focus', function() {
			this.parentElement.classList.add('focused');
		});

		input.addEventListener('blur', function() {
			this.parentElement.classList.remove('focused');
		});
	});
	<?php endif; ?>
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>