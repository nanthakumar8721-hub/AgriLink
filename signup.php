<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';

include __DIR__ . '/partials/header.php';
?>
<!-- Auth Module Background -->
<div class="consumer-module-bg module-bg-loading"></div>

<div class="login-page">
	<div class="login-container" style="background: var(--panel); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 4px 6px var(--shadow); max-width: 500px;">
		<div class="login-header">
			<div class="login-logo">
				<span class="login-logo-icon">🌾</span>
				<h1>AgriLink</h1>
			</div>
			<h2>Join AgriLink Today</h2>
			<p>Choose your role to get started</p>
		</div>

		<div class="role-selection" style="display: grid; gap: 1.5rem; margin-top: 2rem;">
			<div class="role-card" style="background: var(--card-bg); border: 1px solid var(--border); border-radius: 8px; padding: 2rem; text-align: center; transition: all 0.3s ease; cursor: pointer;" onclick="window.location.href='farmer_signup.php'">
				<div style="font-size: 3rem; margin-bottom: 1rem;">🌾</div>
				<h3 style="color: var(--accent); margin: 0 0 0.5rem 0;">Farmer</h3>
				<p style="color: var(--text); margin: 0; line-height: 1.5;">Create your farm profile and start selling fresh produce</p>
				<button class="btn" style="margin-top: 1rem; width: 100%;">Sign Up as Farmer</button>
			</div>

			<div class="role-card" style="background: var(--card-bg); border: 1px solid var(--border); border-radius: 8px; padding: 2rem; text-align: center; transition: all 0.3s ease; cursor: pointer;" onclick="window.location.href='consumer_signup.php'">
				<div style="font-size: 3rem; margin-bottom: 1rem;">🛒</div>
				<h3 style="color: var(--accent); margin: 0 0 0.5rem 0;">Consumer</h3>
				<p style="color: var(--text); margin: 0; line-height: 1.5;">Join to buy fresh produce directly from local farmers</p>
				<button class="btn" style="margin-top: 1rem; width: 100%;">Sign Up as Consumer</button>
			</div>
		</div>

		<div class="login-footer" style="margin-top: 2rem; text-align: center;">
			<p style="color: var(--muted);">Already have an account? <a href="login.php" style="color: var(--accent);">Login here</a></p>
		</div>
	</div>
</div>

<style>
.role-card:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 25px var(--shadow);
	border-color: var(--accent);
}

.role-card h3 {
	font-size: 1.5rem;
	font-weight: 600;
}

.role-card p {
	font-size: 0.95rem;
}
</style>

<?php include __DIR__ . '/partials/footer.php'; ?>
