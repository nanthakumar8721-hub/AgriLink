<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_role('consumer');

$pdo = get_pdo();

// Get categories for quick filter
$stmt = $pdo->query('SELECT * FROM categories ORDER BY name LIMIT 6');
$featured_categories = $stmt->fetchAll();

// Get all products for carousel with category info
$stmt = $pdo->query("SELECT p.*, u.name as farmer_name, c.name as category_name, c.icon as category_icon FROM products p JOIN users u ON p.farmer_id=u.id LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$all_products = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<!-- Consumer Module Background -->
<div class="consumer-module-bg module-bg-loading"></div>

<!-- Consumer Module Content -->
<div class="consumer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card">
				<h3>🛒 Consumer Dashboard</h3>
				<p>Discover fresh products from local farmers.</p>

				<!-- Quick Category Filter -->
				<?php if (count($featured_categories) > 0) { ?>
					<div style="margin: 2rem 0;">
						<h4 style="text-align: center; color: var(--accent); margin-bottom: 1rem;">🏷️ Shop by Category</h4>
						<div style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center; margin-bottom: 2rem;">
							<?php foreach ($featured_categories as $cat) { ?>
								<a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/browse.php?category=<?php echo e($cat['id']); ?>"
								   class="btn"
								   style="background: rgba(34, 197, 94, 0.1); color: var(--accent); border: 1px solid rgba(34, 197, 94, 0.2); text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 25px; font-size: 0.9rem; transition: all 0.3s ease;">
									<?php echo e($cat['icon']); ?> <?php echo e($cat['name']); ?>
								</a>
							<?php } ?>
							<a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/browse.php"
							   class="btn"
							   style="background: var(--accent); color: white; text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 25px; font-size: 0.9rem;">
								View All →
							</a>
						</div>
					</div>
				<?php } ?>

				<?php if (count($all_products) > 0) { ?>
					<h4 style="text-align: center; color: var(--accent); margin: 2rem 0 1rem 0; font-size: 1.5rem;">🌟 Featured Products</h4>

					<!-- Horizontal Scrollable Products Container -->
					<div class="products-scroll-container">
						<div class="products-scroll-wrapper">
							<?php foreach ($all_products as $p) { ?>
								<div class="product-card-scroll">
									<a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/product.php?id=<?php echo e($p['id']); ?>" style="text-decoration: none; color: inherit;">
										<?php if ($p['image_path']) { ?>
											<img src="<?php echo e(UPLOAD_URL . '/' . $p['image_path']); ?>" alt="<?php echo e($p['name']); ?>">
										<?php } else { ?>
											<div style="width: 100%; height: 200px; background: rgba(241, 245, 249, 0.1); display: flex; align-items: center; justify-content: center; border-radius: 8px 8px 0 0; border: 1px solid rgba(34, 197, 94, 0.1);">
												<span style="color: var(--muted);">📷 No Image</span>
											</div>
										<?php } ?>
										<div style="padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column;">
											<h4 style="margin: 0 0 0.5rem 0; font-size: 1.2rem;"><?php echo e($p['name']); ?></h4>
											<?php if ($p['category_name']) { ?>
												<p style="margin: 0.25rem 0; font-size: 0.85rem; color: var(--accent); font-weight: 500;"><?php echo e($p['category_icon']); ?> <?php echo e($p['category_name']); ?></p>
											<?php } ?>
											<p style="margin: 0.25rem 0; font-size: 0.9rem; color: var(--muted);">👨‍🌾 By <?php echo e($p['farmer_name']); ?></p>
											<p style="margin: 0.25rem 0; font-size: 0.9rem; color: var(--muted);">📅 Harvest: <?php echo e($p['harvest_date']); ?></p>
											<p class="price" style="margin: 0.5rem 0; font-size: 1.3rem; font-weight: 600;">💰 ₹<?php echo e(number_format($p['price'],2)); ?> (per kg)</p>
											<p style="margin: 0.25rem 0; font-size: 0.9rem; color: var(--muted);">📦 Stock: <?php echo e($p['quantity']); ?> units</p>
										</div>
									</a>
								</div>
							<?php } ?>
						</div>

						<!-- Scroll Indicators -->
						<div class="scroll-indicators">
							<div class="scroll-indicator left-indicator" id="leftIndicator">
								<span>‹</span>
							</div>
							<div class="scroll-indicator right-indicator" id="rightIndicator">
								<span>›</span>
							</div>
						</div>
					</div>

					<div class="btn-container">
						<a class="btn btn-secondary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/consumer/browse.php">📋 View All Products</a>
					</div>
				<?php } else { ?>
					<div style="text-align: center; padding: 3rem 2rem; color: var(--muted);">
						<div style="font-size: 4rem; margin-bottom: 1rem;">🌾</div>
						<h4 style="color: var(--accent); margin-bottom: 1rem;">No Products Available</h4>
						<p style="font-size: 1.1rem; line-height: 1.6;">Farmers haven't added any products yet. Check back soon for fresh produce!</p>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>

<script>
// Horizontal Scroll Functionality
document.addEventListener('DOMContentLoaded', function() {
    const scrollContainer = document.querySelector('.products-scroll-wrapper');
    const leftIndicator = document.getElementById('leftIndicator');
    const rightIndicator = document.getElementById('rightIndicator');

    if (scrollContainer && leftIndicator && rightIndicator) {
        // Update scroll indicators
        function updateScrollIndicators() {
            const scrollLeft = scrollContainer.scrollLeft;
            const scrollWidth = scrollContainer.scrollWidth;
            const clientWidth = scrollContainer.clientWidth;

            leftIndicator.style.opacity = scrollLeft > 0 ? '1' : '0.3';
            rightIndicator.style.opacity = scrollLeft < (scrollWidth - clientWidth - 10) ? '1' : '0.3';
        }

        // Initial update
        updateScrollIndicators();

        // Update on scroll
        scrollContainer.addEventListener('scroll', updateScrollIndicators);

        // Scroll indicators click handlers
        leftIndicator.addEventListener('click', function() {
            scrollContainer.scrollBy({ left: -300, behavior: 'smooth' });
        });

        rightIndicator.addEventListener('click', function() {
            scrollContainer.scrollBy({ left: 300, behavior: 'smooth' });
        });

        // Touch scroll support
        let isScrolling = false;
        scrollContainer.addEventListener('touchstart', function() {
            isScrolling = true;
        });

        scrollContainer.addEventListener('touchend', function() {
            setTimeout(() => {
                isScrolling = false;
                updateScrollIndicators();
            }, 100);
        });
    }
});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
