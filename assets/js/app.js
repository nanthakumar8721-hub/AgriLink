(function() {
	'use strict';

	const qs = (sel, ctx=document) => ctx.querySelector(sel);
	const qsa = (sel, ctx=document) => Array.from(ctx.querySelectorAll(sel));

	// Loading overlay management
	const loadingOverlay = {
		show: function(text = 'Loading...') {
			let overlay = qs('.loading-overlay');
			if (!overlay) {
				overlay = document.createElement('div');
				overlay.className = 'loading-overlay';
				overlay.innerHTML = `
					<div class="loading-content">
						<div class="loading-spinner"></div>
						<div class="loading-text">${text}</div>
					</div>
				`;
				document.body.appendChild(overlay);
			}
			overlay.classList.add('show');
		},
		hide: function() {
			const overlay = qs('.loading-overlay');
			if (overlay) {
				overlay.classList.remove('show');
				setTimeout(() => overlay.remove(), 300);
			}
		}
	};

	// Show loading on form submissions
	qsa('form').forEach(form => {
		form.addEventListener('submit', function(e) {
			const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
			if (submitBtn) {
				submitBtn.classList.add('loading');
				submitBtn.disabled = true;
			}
		});
	});

	qsa('[data-confirm]').forEach(function(el) {
		el.addEventListener('click', function(e) {
			const msg = el.getAttribute('data-confirm') || 'Are you sure?';
			if (!confirm(msg)) {
				e.preventDefault();
			}
		});
	});

	// Auto-hide flash after a few seconds with fade
	setTimeout(function(){
		qsa('.flash').forEach(function(el){
			el.style.opacity = '0';
			setTimeout(() => el.style.display = 'none', 300);
		});
	}, 4000);

	// Page load animation
	document.addEventListener('DOMContentLoaded', function() {
		document.body.classList.add('page-loading');

		// Initialize video player if present
		initializeVideoPlayer();
	});

	// Improved toggle handler for elements
	qsa('[data-toggle-target]').forEach(function(btn){
		btn.addEventListener('click', function(e){
			e.preventDefault();
			e.stopPropagation();
			const sel = btn.getAttribute('data-toggle-target');
			if (!sel) return;
			const target = qs(sel);
			if (!target) return;
			
			// Toggle display
			if (target.style.display === 'none' || target.style.display === '') {
				target.style.display = 'block';
			} else {
				target.style.display = 'none';
			}
		});
	});

	// Debug: Log when script loads
	console.log('AgriLink JS loaded successfully');
})();

// Toggle section visibility
function toggleSection(sectionId) {
	const section = document.getElementById(sectionId);
	if (section) {
		// Use class-based toggle for more reliable behavior
		if (section.classList.contains('hidden')) {
			section.classList.remove('hidden');
			section.style.display = 'block';
		} else {
			section.classList.add('hidden');
			section.style.display = 'none';
		}
	}
}

// Highlight order row when navigating from notification
document.addEventListener('DOMContentLoaded', function() {
	console.log('DOM loaded, initializing mobile navigation...');
	
	// Check if there's a hash in the URL (order ID)
	if (window.location.hash) {
		const orderId = window.location.hash.substring(1);
		const orderRow = document.getElementById(orderId);
		
		if (orderRow) {
			// Add highlighting class
			orderRow.classList.add('order-row-highlight');
			
			// Scroll to the order row
			orderRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
			
			// Remove highlighting after animation
			setTimeout(() => {
				orderRow.classList.remove('order-row-highlight');
			}, 3000);
		}
	}
	
	// Professional Navigation Functionality
	const navToggle = document.getElementById('navToggle');
	const navMenu = document.getElementById('navMenu');
	const userProfileBtn = document.getElementById('userProfileBtn');
	const userDropdownMenu = document.getElementById('userDropdownMenu');

	console.log('Navigation elements:', { navToggle, navMenu, userProfileBtn, userDropdownMenu });

	// Mobile navigation functionality
	if (navToggle && navMenu) {
		console.log('Setting up mobile navigation...');

		navToggle.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();
			console.log('Mobile nav toggle clicked');

			navToggle.classList.toggle('active');
			navMenu.classList.toggle('active');
		});

		// Close mobile menu when clicking outside
		document.addEventListener('click', function(e) {
			if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
				navToggle.classList.remove('active');
				navMenu.classList.remove('active');
			}
		});
	}

	// User profile dropdown functionality
	if (userProfileBtn && userDropdownMenu) {
		console.log('Setting up user profile dropdown...');

		userProfileBtn.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();

			// Close other dropdowns
			document.querySelectorAll('.dropdown-menu').forEach(menu => {
				if (menu !== userDropdownMenu) {
					menu.style.opacity = '0';
					menu.style.visibility = 'hidden';
				}
			});

			// Toggle user dropdown
			const isVisible = userDropdownMenu.style.opacity === '1';
			userDropdownMenu.style.opacity = isVisible ? '0' : '1';
			userDropdownMenu.style.visibility = isVisible ? 'hidden' : 'visible';
		});

		// Close user dropdown when clicking outside
		document.addEventListener('click', function(e) {
			if (!userProfileBtn.contains(e.target) && !userDropdownMenu.contains(e.target)) {
				userDropdownMenu.style.opacity = '0';
				userDropdownMenu.style.visibility = 'hidden';
			}
		});
	}

	// Navigation dropdown functionality for desktop
	document.querySelectorAll('.dropdown-trigger').forEach(trigger => {
		trigger.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();

			const dropdown = this.parentElement.querySelector('.dropdown-menu');

			// Close other dropdowns
			document.querySelectorAll('.dropdown-menu').forEach(menu => {
				if (menu !== dropdown) {
					menu.style.opacity = '0';
					menu.style.visibility = 'hidden';
				}
			});

			// Toggle current dropdown
			const isVisible = dropdown.style.opacity === '1';
			dropdown.style.opacity = isVisible ? '0' : '1';
			dropdown.style.visibility = isVisible ? 'hidden' : 'visible';
		});
	});

	// Close all dropdowns when clicking outside
	document.addEventListener('click', function(e) {
		if (!e.target.closest('.nav-dropdown') && !e.target.closest('.user-profile-dropdown')) {
			document.querySelectorAll('.dropdown-menu, .user-dropdown-menu').forEach(menu => {
				menu.style.opacity = '0';
				menu.style.visibility = 'hidden';
			});
		}
	});
	
	// Initialize form validation
	initializeFormValidation();

	// Order details modal functionality
	const orderModal = document.getElementById('orderModal');
	const closeModalBtn = document.getElementById('closeModalBtn');
	const orderDetails = document.getElementById('orderDetails');

	console.log('=== ORDER MODAL DEBUG ===');
	console.log('Modal elements found:', {
		orderModal: !!orderModal,
		closeModalBtn: !!closeModalBtn,
		orderDetails: !!orderDetails
	});

	if (orderModal) {
		console.log('Modal current display:', window.getComputedStyle(orderModal).display);
	}

	// Handle order row clicks
	document.querySelectorAll('.order-row').forEach(row => {
		row.addEventListener('click', function() {
			const orderId = this.getAttribute('data-order-id');
			console.log('Order row clicked, orderId:', orderId);
			showOrderDetails(orderId);
		});
	});

	// Fallback: if no order rows found, show message
	if (document.querySelectorAll('.order-row').length === 0) {
		console.log('No order rows found on this page');
	}

	// Close modal
	if (closeModalBtn) {
		closeModalBtn.addEventListener('click', function() {
			orderModal.style.display = 'none';
		});
	}

	// Close modal when clicking outside
	if (orderModal) {
		orderModal.addEventListener('click', function(e) {
			if (e.target === orderModal) {
				orderModal.style.display = 'none';
			}
		});
	}

	function showOrderDetails(orderId) {
		// Find order data (this would normally come from a server request)
		// For now, we'll use the data from the PHP array passed to JavaScript
		console.log('window.orderData:', window.orderData);
		const orderData = window.orderData ? window.orderData[orderId] : null;

		if (!orderData) {
			console.error('Order data not found for ID:', orderId);
			alert('Order data not found for ID: ' + orderId);
			return;
		}

		console.log('Order data found:', orderData);

		// Populate modal with order details
		orderDetails.innerHTML = `
			<div style="display: flex; gap: 2rem; height: 100%;">
				<div style="flex: 1;">
					<h5 style="color: var(--accent); margin-bottom: 1rem;">📦 Product Information</h5>
					<div style="background: rgba(34, 197, 94, 0.05); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
						<h6 style="color: var(--text); margin: 0 0 0.5rem 0;">${orderData.product_name}</h6>
						<p style="margin: 0.25rem 0; color: var(--text);"><strong>Price per unit:</strong> ₹${orderData.price}</p>
						<p style="margin: 0.25rem 0; color: var(--text);"><strong>Ordered Quantity:</strong> ${orderData.quantity}</p>
						<p style="margin: 0.25rem 0; color: var(--text);"><strong>Total Price:</strong> ₹${orderData.total_price}</p>
						<p style="margin: 0.25rem 0; color: var(--text);"><strong>Harvest Date:</strong> ${orderData.harvest_date}</p>
						<p style="margin: 0.25rem 0; color: var(--text);"><strong>Status:</strong> <span class="status-${orderData.status.toLowerCase()}">${orderData.status}</span></p>
						<p style="margin: 0.25rem 0; color: var(--text);"><strong>Order Date:</strong> ${orderData.created_at}</p>
					</div>
				</div>
				<div style="flex: 1;">
					<h5 style="color: var(--accent); margin-bottom: 1rem;">👨‍🌾 Farmer Information</h5>
					<div style="background: rgba(34, 197, 94, 0.05); padding: 1rem; border-radius: 8px;">
						<h6 style="color: var(--text); margin: 0 0 0.5rem 0;">${orderData.farmer_name}</h6>
						<p style="margin: 0.25rem 0; color: var(--text);"><strong>Email:</strong> ${orderData.farmer_email}</p>
						${orderData.farmer_phone ? `<p style="margin: 0.25rem 0; color: var(--text);"><strong>Phone:</strong> ${orderData.farmer_phone}</p>` : ''}
						${orderData.farmer_address ? `<p style="margin: 0.25rem 0; color: var(--text);"><strong>Address:</strong> ${orderData.farmer_address}</p>` : ''}
					</div>
				</div>
			</div>
		`;

		// Show modal
		console.log('Showing modal for order:', orderId);
		orderModal.style.display = 'block';
	}
});

// Test function for debugging modal
function testModal() {
	console.log('Test modal button clicked');
	const orderModal = document.getElementById('orderModal');
	const orderDetails = document.getElementById('orderDetails');

	if (orderModal && orderDetails) {
		orderDetails.innerHTML = '<div style="text-align: center; padding: 2rem;"><h3>Test Modal</h3><p>This is a test to see if the modal works.</p><p>Modal elements found and working!</p></div>';
		orderModal.style.display = 'block';
		console.log('Test modal shown successfully');
	} else {
		alert('Modal elements not found!');
		console.error('Modal elements not found:', { orderModal, orderDetails });
	}
}

// Form validation functions
function initializeFormValidation() {
	// Signup form validation
	const signupForm = document.getElementById('signupForm');
	if (signupForm) {
		setupSignupValidation(signupForm);
	}
	
	// Login form validation
	const loginForm = document.getElementById('loginForm');
	if (loginForm) {
		setupLoginValidation(loginForm);
	}
}

function setupSignupValidation(form) {
	const passwordInput = form.querySelector('#password');
	const phoneInput = form.querySelector('#phone');
	const passwordStrength = form.querySelector('#passwordStrength');
	
	if (phoneInput) {
		// Phone number validation - only allow digits
		phoneInput.addEventListener('input', function(e) {
			this.value = this.value.replace(/[^0-9]/g, '');
			if (this.value.length > 10) {
				this.value = this.value.slice(0, 10);
			}
			validateField(this);
		});
	}
	
	if (passwordInput && passwordStrength) {
		// Password validation
		passwordInput.addEventListener('input', function() {
			validatePassword(this.value, passwordStrength);
			validateField(this);
		});
	}
	
	// Form submission validation
	form.addEventListener('submit', function(e) {
		if (!form.checkValidity()) {
			e.preventDefault();
			// Trigger validation display
			Array.from(form.elements).forEach(element => {
				if (element.tagName === 'INPUT' || element.tagName === 'SELECT' || element.tagName === 'TEXTAREA') {
					validateField(element);
				}
			});
		}
	});
}

function setupLoginValidation(form) {
	const passwordInput = form.querySelector('#password');
	
	if (passwordInput) {
		// Password validation
		passwordInput.addEventListener('input', function() {
			validateField(this);
		});
	}
	
	// Form submission validation
	form.addEventListener('submit', function(e) {
		if (!form.checkValidity()) {
			e.preventDefault();
			// Trigger validation display
			Array.from(form.elements).forEach(element => {
				if (element.tagName === 'INPUT') {
					validateField(element);
				}
			});
		}
	});
}

function validateField(field) {
	if (field.checkValidity()) {
		field.classList.remove('invalid');
		field.classList.add('valid');
	} else {
		field.classList.remove('valid');
		field.classList.add('invalid');
	}
}

function validatePassword(password, strengthElement) {
	let strength = 0;
	let feedback = '';
	
	if (password.length >= 6) strength++;
	if (password.match(/[a-z]/)) strength++;
	if (password.match(/[A-Z]/)) strength++;
	if (password.match(/[0-9]/)) strength++;
	if (password.match(/[^a-zA-Z0-9]/)) strength++;
	
	switch(strength) {
		case 0:
		case 1:
			feedback = '<span class="weak">Weak</span>';
			break;
		case 2:
		case 3:
			feedback = '<span class="medium">Medium</span>';
			break;
		case 4:
		case 5:
			feedback = '<span class="strong">Strong</span>';
			break;
	}
	
	if (strengthElement) {
		strengthElement.innerHTML = feedback;
	}
}

// Mobile Navigation Toggle
document.addEventListener('DOMContentLoaded', function() {
	const navToggle = document.getElementById('navToggle');
	const mobileMenu = document.getElementById('mobileMenu');
	const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
	const mobileMenuClose = document.getElementById('mobileMenuClose');

	function openMobileMenu() {
		navToggle.classList.add('active');
		mobileMenu.classList.add('active');
		mobileMenuOverlay.classList.add('active');
		document.body.style.overflow = 'hidden'; // Prevent background scrolling
	}

	function closeMobileMenu() {
		navToggle.classList.remove('active');
		mobileMenu.classList.remove('active');
		mobileMenuOverlay.classList.remove('active');
		document.body.style.overflow = ''; // Restore scrolling
	}

	if (navToggle) {
		navToggle.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();

			if (mobileMenu.classList.contains('active')) {
				closeMobileMenu();
			} else {
				openMobileMenu();
			}
		});
	}

	// Close menu with close button
	if (mobileMenuClose) {
		mobileMenuClose.addEventListener('click', closeMobileMenu);
	}

	// Close menu when clicking overlay
	if (mobileMenuOverlay) {
		mobileMenuOverlay.addEventListener('click', closeMobileMenu);
	}

	// Close menu when clicking on a menu item (for navigation)
	const mobileNavItems = document.querySelectorAll('.mobile-nav-item');
	mobileNavItems.forEach(item => {
		item.addEventListener('click', function() {
			// Only close if it's not the signup button (which has different styling)
			if (!this.classList.contains('nav-signup')) {
				closeMobileMenu();
			}
		});
	});

	// Close menu on window resize to desktop
	window.addEventListener('resize', function() {
		if (window.innerWidth > 768) {
			closeMobileMenu();
		}
	});

	// Close menu on escape key
	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
			closeMobileMenu();
		}
	});
});

// Professional Video Player Functionality
function initializeVideoPlayer() {
	const video = document.getElementById('productVideo');
	const playBtn = document.getElementById('playBtn');

	if (!video || !playBtn) {
		return; // Video player elements not found
	}

	let isPlaying = false;

	// Play/Pause functionality
	function togglePlay() {
		if (isPlaying) {
			video.pause();
		} else {
			video.play();
		}
		isPlaying = !isPlaying;
	}

	// No additional functions needed for minimal player

	// Event listeners
	playBtn.addEventListener('click', togglePlay);
	video.addEventListener('click', togglePlay);
	video.addEventListener('play', () => {
		isPlaying = true;
	});
	video.addEventListener('pause', () => {
		isPlaying = false;
	});

	// Keyboard shortcuts
	document.addEventListener('keydown', (e) => {
		if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

		switch(e.code) {
			case 'Space':
				e.preventDefault();
				togglePlay();
				break;
		}
	});

	// Show loading state
	video.addEventListener('loadstart', () => {
		video.parentElement.classList.add('loading');
	});

	video.addEventListener('canplay', () => {
		video.parentElement.classList.remove('loading');
	});

	console.log('Professional video player initialized');
}


