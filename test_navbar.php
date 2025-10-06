<?php
// Test file to verify navbar active menu functionality
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/auth.php';

// Simulate different pages to test active menu
$test_pages = [
    '/consumer/dashboard.php' => 'Dashboard',
    '/consumer/browse.php' => 'Browse Products',
    '/consumer/orders.php' => 'My Orders',
    '/consumer/notifications.php' => 'Notifications'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Navbar Test</title>
    <link rel="stylesheet" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/assets/css/style.css">
    <style>
        body { padding-top: 100px; }
        .test-section { margin: 2rem auto; max-width: 800px; padding: 2rem; }
        .test-card { background: var(--panel); border: 1px solid var(--border); border-radius: 8px; padding: 1.5rem; margin: 1rem 0; }
        .test-card h3 { color: var(--accent); margin-top: 0; }
        .navbar-demo { background: var(--navbar-bg); border: 1px solid var(--border); border-radius: 8px; padding: 1rem; margin: 1rem 0; }
    </style>
</head>
<body>
    <div class="test-section">
        <h2>🧪 Navbar Active Menu Test</h2>
        <p>This test demonstrates how the active menu highlighting works for different pages.</p>

        <?php foreach ($test_pages as $page_path => $page_name) { ?>
            <div class="test-card">
                <h3>Testing: <?php echo $page_name; ?> (<?php echo $page_path; ?>)</h3>
                <p>Simulated current page: <code><?php echo $page_path; ?></code></p>

                <div class="navbar-demo">
                    <div style="display: flex; gap: 1.5rem; align-items: center;">
                        <?php
                        $current = $page_path; // Simulate current page
                        ?>
                        <a href="#" class="<?php echo strpos($current, '/consumer/dashboard.php') !== false ? 'active' : ''; ?>">Home</a>
                        <a href="#" class="<?php echo strpos($current, '/consumer/browse.php') !== false ? 'active' : ''; ?>">Browse Products</a>
                        <a href="#" class="<?php echo strpos($current, '/consumer/orders.php') !== false ? 'active' : ''; ?>">My Orders</a>
                        <a href="#" class="<?php echo strpos($current, '/consumer/notifications.php') !== false ? 'active' : ''; ?>">Notifications</a>
                        <a href="#">Logout</a>
                    </div>
                </div>

                <p><strong>Expected:</strong> The "<?php echo $page_name; ?>" menu item should have a green background with white text, while others remain with regular styling.</p>
            </div>
        <?php } ?>

        <div class="test-card">
            <h3>🎨 Color Difference Verification</h3>
            <p>The active menu items use these CSS properties:</p>
            <ul>
                <li><strong>Background:</strong> <code>var(--accent)</code> = #22c55e (Green)</li>
                <li><strong>Text Color:</strong> <code>white</code></li>
                <li><strong>Font Weight:</strong> <code>600</code> (Bold)</li>
            </ul>
            <p>Regular menu items use:</p>
            <ul>
                <li><strong>Text Color:</strong> <code>var(--text)</code> = #f1f5f9 (Light gray/white)</li>
                <li><strong>Font Weight:</strong> <code>500</code> (Normal)</li>
            </ul>
        </div>
    </div>
</body>
</html>