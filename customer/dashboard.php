<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_role('customer');

$pdo = get_pdo();

// Get all products for carousel
$stmt = $pdo->query("SELECT p.*, u.name as farmer_name FROM products p JOIN users u ON p.farmer_id=u.id ORDER BY p.created_at DESC");
$all_products = $stmt->fetchAll();

include __DIR__ . '/../partials/header.php';
?>
<!-- Customer Module Background -->
<div class="customer-module-bg module-bg-loading"></div>

<!-- Customer Module Content -->
<div class="customer-module-content">
	<div class="grid">
		<div class="col-12">
			<div class="card">
				<h3>🛒 Customer Dashboard</h3>
				<p>Discover fresh products from local farmers.</p>
				
				<?php if (count($all_products) > 0) { ?>
					<h4 style="text-align: center; color: var(--accent); margin: 2rem 0 1rem 0; font-size: 1.5rem;">🌟 Featured Products</h4>
					
					<!-- Product Carousel Container -->
					<div class="product-carousel-container">
						<!-- Left Arrow -->
						<button class="carousel-arrow carousel-left" onclick="slideProducts('left')" <?php echo (count($all_products) <= 3) ? 'disabled' : ''; ?>>
							&lt;
						</button>
						
						<!-- Products Container -->
						<div class="products-carousel">
							<div class="products-track" id="productsTrack">
								<?php foreach ($all_products as $p) { ?>
									<div class="product-card">
										<a href="<?php echo rtrim(e(BASE_URL), '/'); ?>/customer/product.php?id=<?php echo e($p['id']); ?>" style="text-decoration: none; color: inherit;">
											<?php if ($p['image_path']) { ?>
												<img src="<?php echo e(UPLOAD_URL . '/' . $p['image_path']); ?>" alt="<?php echo e($p['name']); ?>">
											<?php } else { ?>
												<div style="width: 100%; height: 200px; background: rgba(241, 245, 249, 0.1); display: flex; align-items: center; justify-content: center; border-radius: 8px 8px 0 0; border: 1px solid rgba(34, 197, 94, 0.1);">
													<span style="color: var(--muted);">📷 No Image</span>
												</div>
											<?php } ?>
											<div style="padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column;">
												<h4 style="margin: 0 0 0.5rem 0; font-size: 1.2rem;"><?php echo e($p['name']); ?></h4>
												<p style="margin: 0.25rem 0; font-size: 0.9rem; color: var(--muted);">👨‍🌾 By <?php echo e($p['farmer_name']); ?></p>
												<p style="margin: 0.25rem 0; font-size: 0.9rem; color: var(--muted);">📅 Harvest: <?php echo e($p['harvest_date']); ?></p>
												<p class="price" style="margin: 0.5rem 0; font-size: 1.3rem; font-weight: 600;">💰 ₹<?php echo e(number_format($p['price'],2)); ?></p>
												<p style="margin: 0.25rem 0; font-size: 0.9rem; color: var(--muted);">📦 Stock: <?php echo e($p['quantity']); ?> units</p>
											</div>
										</a>
									</div>
								<?php } ?>
							</div>
						</div>
						
						<!-- Right Arrow -->
						<button class="carousel-arrow carousel-right" onclick="slideProducts('right')" <?php echo (count($all_products) <= 3) ? 'disabled' : ''; ?>>
							&gt;
						</button>
					</div>
					
					<div class="btn-container">
						<a class="btn btn-secondary" href="<?php echo rtrim(e(BASE_URL), '/'); ?>/customer/browse.php">📋 View All Products</a>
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
let currentPosition = 0;
const productsPerView = 3;
const totalProducts = <?php echo count($all_products); ?>;

function slideProducts(direction) {
	const track = document.getElementById('productsTrack');
	const maxPosition = Math.max(0, totalProducts - productsPerView);
	
	if (direction === 'left') {
		currentPosition = Math.max(0, currentPosition - 1);
	} else {
		currentPosition = Math.min(maxPosition, currentPosition + 1);
	}
	
	// Calculate the slide distance
	const slideDistance = currentPosition * (100 / productsPerView);
	track.style.transform = `translateX(-${slideDistance}%)`;
	
	// Update arrow states
	updateArrowStates();
}

function updateArrowStates() {
	const leftArrow = document.querySelector('.carousel-left');
	const rightArrow = document.querySelector('.carousel-right');
	
	leftArrow.disabled = currentPosition === 0;
	rightArrow.disabled = currentPosition >= totalProducts - productsPerView;
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>


