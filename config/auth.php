<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

start_session_once();

function current_user(): ?array {
	return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
	return current_user() !== null;
}

function require_login(): void {
	if (!is_logged_in()) {
		set_flash('warning', 'Please login to continue.');
		redirect('login.php');
	}
}

function require_role(string $role): void {
	require_login();
	$user = current_user();
	// Allow farmers to access consumer features (buying)
	if ($role === 'consumer' && $user['role'] === 'farmer') {
		return; // Allow access
	}
	if (!$user || $user['role'] !== $role) {
		set_flash('danger', 'Unauthorized access.');
		redirect('index.php');
	}
}

function validate_password(string $password): bool {
	return strlen($password) >= 6;
}

function validate_phone(string $phone): bool {
	return strlen($phone) === 10 && ctype_digit($phone);
}

function login_user(string $email, string $password): bool {
	$pdo = get_pdo();
	$emailLower = strtolower($email);
	$stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE LOWER(email) = ? LIMIT 1');
	$stmt->execute([$emailLower]);
	$user = $stmt->fetch();
	if ($user && password_verify($password, $user['password_hash'])) {
		$_SESSION['user'] = [
			'id' => (int)$user['id'],
			'name' => $user['name'],
			'email' => $user['email'],
			'role' => $user['role']
		];
		return true;
	}
	return false;
}

function signup_user(string $name, string $email, string $password, string $role, string $address = '', string $phone = ''): bool {
	// Validate inputs
	if (!validate_password($password)) {
		return false;
	}
	if ($phone && !validate_phone($phone)) {
		return false;
	}
	
	$pdo = get_pdo();
	$hash = password_hash($password, PASSWORD_DEFAULT);
	$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, address, phone) VALUES (?, ?, ?, ?, ?, ?)');
	try {
		$stmt->execute([$name, $email, $hash, $role, $address, $phone]);
		return true;
	} catch (PDOException $e) {
		return false;
	}
}

function logout_user(): void {
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000,
			$params['path'], $params['domain'], $params['secure'], $params['httponly']
		);
	}
	session_destroy();
}

function redirect_to_dashboard(): never {
	$user = current_user();
	if ($user && $user['role'] === 'farmer') {
		redirect('farmer/dashboard.php');
	}
	if ($user && $user['role'] === 'consumer') {
		redirect('/consumer/dashboard.php');
	}
	redirect('index.php');
}

function create_notification(int $userId, string $message, ?int $orderId = null): void {
	$pdo = get_pdo();
	$stmt = $pdo->prepare('INSERT INTO notifications (user_id, message, order_id) VALUES (?, ?, ?)');
	$stmt->execute([$userId, $message, $orderId]);
}

function forgot_password(string $email): bool {
	// Validate email format
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		return false;
	}

	$pdo = get_pdo();
	$emailLower = strtolower($email);
	$stmt = $pdo->prepare('SELECT id, name FROM users WHERE LOWER(email) = ? LIMIT 1');
	$stmt->execute([$emailLower]);
	$user = $stmt->fetch();

	if ($user) {
		// Generate reset token
		$resetToken = generate_reset_token();
		$resetExpires = date('Y-m-d H:i:s', strtotime('+1 hour'));

		// Store token in database
		$stmt = $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?');
		$stmt->execute([$resetToken, $resetExpires, $user['id']]);

		// Send reset email
		$resetLink = BASE_URL . "/reset_password.php?token=" . urlencode($resetToken);
		$subject = 'Password Reset - AgriLink';
		$message = "
		<html>
		<head>
			<title>Password Reset</title>
		</head>
		<body>
			<h2>Password Reset Request</h2>
			<p>Hello {$user['name']},</p>
			<p>You have requested to reset your password for your AgriLink account.</p>
			<p>Click the link below to reset your password:</p>
			<p><a href='{$resetLink}' style='background: #22c55e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Reset Password</a></p>
			<p>This link will expire in 1 hour.</p>
			<p>If you didn't request this password reset, please ignore this email.</p>
			<p>Best regards,<br>AgriLink Team</p>
		</body>
		</html>
		";

		return send_email($email, $subject, $message);
	}
	return false;
}

?>


