/**
 * ZeroWaste Lifestyle Pro Theme JavaScript
 * Modern functionality for enhanced user experience
 *
 * @package ZeroWaste_Lifestyle_Pro
 */

(function() {
	'use strict';

	// Utility Functions
	const Utils = {
		// Modern DOM ready
		ready: function(fn) {
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', fn);
			} else {
				fn();
			}
		},

		// Throttle function for performance
		throttle: function(func, limit) {
			let inThrottle;
			return function() {
				const args = arguments;
				const context = this;
				if (!inThrottle) {
					func.apply(context, args);
					inThrottle = true;
					setTimeout(() => inThrottle = false, limit);
				}
			};
		},

		// Debounce function
		debounce: function(func, wait) {
			let timeout;
			return function executedFunction(...args) {
				const later = () => {
					clearTimeout(timeout);
					func(...args);
				};
				clearTimeout(timeout);
				timeout = setTimeout(later, wait);
			};
		},

		// Check if element is in viewport
		isInViewport: function(element, threshold = 0) {
			const rect = element.getBoundingClientRect();
			return (
				rect.top >= 0 - threshold &&
				rect.left >= 0 &&
				rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) + threshold &&
				rect.right <= (window.innerWidth || document.documentElement.clientWidth)
			);
		}
	};

	// Loading Animation Class
	class LoadingManager {
		constructor() {
			this.overlay = document.getElementById('loading-overlay');
			this.init();
		}

		init() {
			if (this.overlay) {
				// Hide loading overlay when page is fully loaded
				window.addEventListener('load', () => {
					this.hideLoading();
				});

				// Also hide after 3 seconds as fallback
				setTimeout(() => {
					this.hideLoading();
				}, 3000);
			}
		}

		showLoading() {
			if (this.overlay) {
				this.overlay.classList.add('active');
				this.overlay.setAttribute('aria-hidden', 'false');
			}
		}

		hideLoading() {
			if (this.overlay) {
				this.overlay.classList.add('fade-out');
				setTimeout(() => {
					this.overlay.style.display = 'none';
					this.overlay.setAttribute('aria-hidden', 'true');
				}, 500);
			}
		}
	}

	// Back to Top Button
	class BackToTop {
		constructor() {
			this.button = document.querySelector('.back-to-top');
			this.scrollThreshold = 300;
			
			if (this.button) {
				this.init();
			}
		}

		init() {
			this.handleScroll = Utils.throttle(this.handleScroll.bind(this), 100);
			
			window.addEventListener('scroll', this.handleScroll);
			this.button.addEventListener('click', this.scrollToTop.bind(this));
		}

		handleScroll() {
			if (window.pageYOffset > this.scrollThreshold) {
				this.button.classList.add('visible');
			} else {
				this.button.classList.remove('visible');
			}
		}

		scrollToTop() {
			window.scrollTo({
				top: 0,
				behavior: 'smooth'
			});
		}
	}

	// Lazy Loading for Images
	class LazyLoader {
		constructor() {
			this.images = document.querySelectorAll('img[loading="lazy"]');
			this.init();
		}

		init() {
			if ('IntersectionObserver' in window) {
				this.createObserver();
			} else {
				// Fallback for older browsers
				this.loadAllImages();
			}
		}

		createObserver() {
			const options = {
				root: null,
				rootMargin: '50px',
				threshold: 0
			};

			this.observer = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					if (entry.isIntersecting) {
						this.loadImage(entry.target);
						this.observer.unobserve(entry.target);
					}
				});
			}, options);

			this.images.forEach(img => {
				this.observer.observe(img);
			});
		}

		loadImage(img) {
			const src = img.getAttribute('data-src') || img.src;
			
			img.addEventListener('load', () => {
				img.classList.add('loaded');
			});

			if (img.getAttribute('data-src')) {
				img.src = src;
			} else {
				img.classList.add('loaded');
			}
		}

		loadAllImages() {
			this.images.forEach(img => this.loadImage(img));
		}
	}

	// Carbon Footprint Calculator
	class CarbonCalculator {
		constructor() {
			this.form = document.getElementById('carbon-calculator-form');
			this.result = document.getElementById('carbon-result');
			
			if (this.form) {
				this.init();
			}
		}

		init() {
			this.form.addEventListener('submit', this.calculateFootprint.bind(this));
		}

		async calculateFootprint(e) {
			e.preventDefault();
			
			const formData = new FormData(this.form);
			const data = {
				action: 'calculate_carbon_footprint',
				nonce: zwAjax.nonce,
				activity: formData.get('activity'),
				amount: formData.get('amount')
			};

			try {
				const response = await fetch(zwAjax.ajaxurl, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					body: new URLSearchParams(data)
				});

				const result = await response.json();
				
				if (result.success) {
					this.displayResult(result.data);
				} else {
					this.showError('Calculation failed. Please try again.');
				}
			} catch (error) {
				console.error('Carbon calculation error:', error);
				this.showError('Network error. Please check your connection.');
			}
		}

		displayResult(data) {
			if (this.result) {
				this.result.innerHTML = `
					<div class="calculation-result">
						<div class="result-icon">🌍</div>
						<div class="result-content">
							<h3>Your Carbon Footprint</h3>
							<p class="footprint-value">${data.footprint} kg CO₂</p>
							<p class="result-message">${data.message}</p>
						</div>
					</div>
				`;
				this.result.classList.add('visible');
			}
		}

		showError(message) {
			if (this.result) {
				this.result.innerHTML = `
					<div class="calculation-error">
						<div class="error-icon">⚠️</div>
						<p>${message}</p>
					</div>
				`;
				this.result.classList.add('visible');
			}
		}
	}

	// Animated Counters
	class AnimatedCounters {
		constructor() {
			this.counters = document.querySelectorAll('.impact-number[data-count]');
			this.init();
		}

		init() {
			if ('IntersectionObserver' in window) {
				this.createObserver();
			}
		}

		createObserver() {
			const options = {
				root: null,
				rootMargin: '0px',
				threshold: 0.5
			};

			this.observer = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					if (entry.isIntersecting) {
						this.animateCounter(entry.target);
						this.observer.unobserve(entry.target);
					}
				});
			}, options);

			this.counters.forEach(counter => {
				this.observer.observe(counter);
			});
		}

		animateCounter(counter) {
			const target = parseInt(counter.getAttribute('data-count'));
			const duration = 2000; // 2 seconds
			const stepTime = 50; // Update every 50ms
			const steps = duration / stepTime;
			const increment = target / steps;
			let current = 0;

			const timer = setInterval(() => {
				current += increment;
				if (current >= target) {
					counter.textContent = target.toLocaleString();
					clearInterval(timer);
				} else {
					counter.textContent = Math.floor(current).toLocaleString();
				}
			}, stepTime);
		}
	}

	// Form Enhancements
	class FormEnhancements {
		constructor() {
			this.forms = document.querySelectorAll('form');
			this.init();
		}

		init() {
			this.forms.forEach(form => {
				this.enhanceForm(form);
			});
		}

		enhanceForm(form) {
			const inputs = form.querySelectorAll('input, textarea, select');
			
			inputs.forEach(input => {
				// Add focus/blur effects
				input.addEventListener('focus', () => {
					const formGroup = input.closest('.form-group');
					if (formGroup) {
						formGroup.classList.add('focused');
					}
				});

				input.addEventListener('blur', () => {
					const formGroup = input.closest('.form-group');
					if (formGroup) {
						formGroup.classList.remove('focused');
						
						// Add filled class if input has value
						if (input.value.trim() !== '') {
							formGroup.classList.add('filled');
						} else {
							formGroup.classList.remove('filled');
						}
					}
				});

				// Real-time validation
				input.addEventListener('input', Utils.debounce(() => {
					this.validateField(input);
				}, 300));
			});
		}

		validateField(input) {
			const formGroup = input.closest('.form-group');
			let isValid = true;
			let errorMessage = '';

			// Email validation
			if (input.type === 'email' && input.value.trim() !== '') {
				const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				if (!emailRegex.test(input.value)) {
					isValid = false;
					errorMessage = 'Please enter a valid email address.';
				}
			}

			// Required field validation
			if (input.hasAttribute('required') && input.value.trim() === '') {
				isValid = false;
				errorMessage = 'This field is required.';
			}

			// Update UI
			if (formGroup) {
				if (isValid) {
					formGroup.classList.remove('has-error');
					formGroup.classList.add('is-valid');
				} else {
					formGroup.classList.add('has-error');
					formGroup.classList.remove('is-valid');
				}

				// Show/hide error message
				let errorElement = formGroup.querySelector('.form-error');
				if (!errorElement && !isValid) {
					errorElement = document.createElement('div');
					errorElement.className = 'form-error';
					formGroup.appendChild(errorElement);
				}
				
				if (errorElement) {
					errorElement.textContent = errorMessage;
					errorElement.style.display = isValid ? 'none' : 'block';
				}
			}
		}
	}

	// Newsletter Subscription
	class NewsletterHandler {
		constructor() {
			this.form = document.querySelector('.newsletter-form');
			
			if (this.form) {
				this.init();
			}
		}

		init() {
			this.form.addEventListener('submit', this.handleSubmit.bind(this));
		}

		async handleSubmit(e) {
			e.preventDefault();
			
			const submitButton = this.form.querySelector('button[type="submit"]');
			const originalText = submitButton.textContent;
			
			// Show loading state
			submitButton.textContent = 'Subscribing...';
			submitButton.disabled = true;

			try {
				const formData = new FormData(this.form);
				const response = await fetch(this.form.action, {
					method: 'POST',
					body: formData
				});

				if (response.ok) {
					this.showSuccess();
				} else {
					throw new Error('Subscription failed');
				}
			} catch (error) {
				this.showError();
			} finally {
				// Reset button
				setTimeout(() => {
					submitButton.textContent = originalText;
					submitButton.disabled = false;
				}, 2000);
			}
		}

		showSuccess() {
			// Create success message
			const successDiv = document.createElement('div');
			successDiv.className = 'newsletter-success';
			successDiv.innerHTML = `
				<div class="success-icon">✅</div>
				<p>Thank you for subscribing! Check your email for confirmation.</p>
			`;
			
			this.form.parentNode.insertBefore(successDiv, this.form.nextSibling);
			this.form.style.display = 'none';
		}

		showError() {
			// Create error message
			const errorDiv = document.createElement('div');
			errorDiv.className = 'newsletter-error';
			errorDiv.innerHTML = `
				<div class="error-icon">❌</div>
				<p>Subscription failed. Please try again later.</p>
			`;
			
			this.form.appendChild(errorDiv);
			
			// Remove error after 5 seconds
			setTimeout(() => {
				errorDiv.remove();
			}, 5000);
		}
	}

	// Performance Monitor
	class PerformanceMonitor {
		constructor() {
			this.init();
		}

		init() {
			// Monitor Core Web Vitals
			if ('web-vitals' in window) {
				this.measureWebVitals();
			}

			// Monitor page load times
			window.addEventListener('load', () => {
				this.measurePageLoad();
			});
		}

		measureWebVitals() {
			// This would integrate with Google's web-vitals library
			// For now, we'll just log basic performance metrics
			if (performance && performance.getEntriesByType) {
				const navigation = performance.getEntriesByType('navigation')[0];
				if (navigation && console && console.log) {
					console.log('Page Load Time:', Math.round(navigation.loadEventEnd - navigation.fetchStart) + 'ms');
				}
			}
		}

		measurePageLoad() {
			if (performance && performance.timing) {
				const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
				
				// Log performance data (in production, this would be sent to analytics)
				if (window.console && loadTime > 0) {
					console.log(`ZeroWaste Theme Load Time: ${loadTime}ms`);
				}
			}
		}
	}

	// Initialize all components
	Utils.ready(() => {
		// Initialize core functionality
		new LoadingManager();
		new BackToTop();
		new LazyLoader();
		new AnimatedCounters();
		new FormEnhancements();
		new NewsletterHandler();
		new CarbonCalculator();
		
		// Initialize performance monitoring in development
		if (window.console && console.log) {
			new PerformanceMonitor();
		}
		
		// Add theme loaded class
		document.body.classList.add('theme-loaded');
		
		// Fire custom theme loaded event
		const themeLoadedEvent = new CustomEvent('themeLoaded', {
			detail: { theme: 'ZeroWaste Lifestyle Pro' }
		});
		document.dispatchEvent(themeLoadedEvent);
	});

	// Expose utilities globally for extensibility
	window.ZWTheme = {
		Utils: Utils,
		version: '2.0.0'
	};

})();