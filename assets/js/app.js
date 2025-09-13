(function() {
	'use strict';

	const qs = (sel, ctx=document) => ctx.querySelector(sel);
	const qsa = (sel, ctx=document) => Array.from(ctx.querySelectorAll(sel));

	qsa('[data-confirm]').forEach(function(el) {
		el.addEventListener('click', function(e) {
			const msg = el.getAttribute('data-confirm') || 'Are you sure?';
			if (!confirm(msg)) {
				e.preventDefault();
			}
		});
	});

	// Auto-hide flash after a few seconds
	setTimeout(function(){
		qsa('.flash').forEach(function(el){ el.style.display = 'none'; });
	}, 4000);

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
		if (section.style.display === 'none') {
			section.style.display = 'block';
		} else {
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
	
	// Mobile navigation functionality
	const navToggle = document.getElementById('navToggle');
	const navMenu = document.getElementById('navMenu');
	
	console.log('Nav toggle element:', navToggle);
	console.log('Nav menu element:', navMenu);
	
	if (navToggle && navMenu) {
		console.log('Mobile navigation elements found, setting up event listeners...');
		
		// Toggle mobile menu
		navToggle.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();
			console.log('Nav toggle clicked!');
			
			navToggle.classList.toggle('active');
			navMenu.classList.toggle('active');
			
			console.log('Menu active state:', navMenu.classList.contains('active'));
		});
		
		// Close mobile menu when clicking outside
		document.addEventListener('click', function(e) {
			if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
				navToggle.classList.remove('active');
				navMenu.classList.remove('active');
			}
		});
	}
	
	// Initialize form validation
	initializeFormValidation();
});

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
	const navMenu = document.getElementById('navMenu');
	
	if (navToggle && navMenu) {
		navToggle.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();
			console.log('Nav toggle clicked');
			
			navToggle.classList.toggle('active');
			navMenu.classList.toggle('active');
		});
		
		// Close menu when clicking outside
		document.addEventListener('click', function(e) {
			if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
				navToggle.classList.remove('active');
				navMenu.classList.remove('active');
			}
		});
		
		// Close menu on window resize
		window.addEventListener('resize', function() {
			if (window.innerWidth > 768) {
				navToggle.classList.remove('active');
				navMenu.classList.remove('active');
			}
		});
	}
});


