/**
 * ZeroWaste Lifestyle Pro Intersection Observer
 * Modern scroll-based animations and lazy loading
 *
 * @package ZeroWaste_Lifestyle_Pro
 */

(function() {
	'use strict';

	// Animation Observer Class
	class AnimationObserver {
		constructor() {
			this.elements = document.querySelectorAll('.reveal, .animate-on-scroll, .fade-in-up, .slide-in-left, .slide-in-right');
			this.counters = document.querySelectorAll('[data-counter]');
			this.progressBars = document.querySelectorAll('.progress-bar');
			
			this.init();
		}

		init() {
			// Check for Intersection Observer support
			if (!('IntersectionObserver' in window)) {
				// Fallback: add animation classes immediately
				this.elements.forEach(el => el.classList.add('revealed'));
				return;
			}

			this.createObserver();
			this.observeElements();
		}

		createObserver() {
			const options = {
				root: null,
				rootMargin: '-10% 0px -10% 0px',
				threshold: [0, 0.1, 0.5, 1]
			};

			this.observer = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					if (entry.isIntersecting) {
						this.handleIntersection(entry);
					}
				});
			}, options);
		}

		observeElements() {
			// Observe animation elements
			this.elements.forEach(el => {
				this.observer.observe(el);
			});

			// Observe counters
			this.counters.forEach(counter => {
				this.observer.observe(counter);
			});

			// Observe progress bars
			this.progressBars.forEach(bar => {
				this.observer.observe(bar);
			});
		}

		handleIntersection(entry) {
			const element = entry.target;
			const ratio = entry.intersectionRatio;

			// Handle different types of animations
			if (element.classList.contains('reveal') || element.classList.contains('animate-on-scroll')) {
				this.animateReveal(element, ratio);
			}

			if (element.hasAttribute('data-counter')) {
				this.animateCounter(element);
			}

			if (element.classList.contains('progress-bar')) {
				this.animateProgressBar(element);
			}

			// Custom animations based on data attributes
			this.handleCustomAnimations(element, ratio);
		}

		animateReveal(element, ratio) {
			if (ratio > 0.1) {
				element.classList.add('revealed');
				
				// Add staggered animation delay for child elements
				const children = element.querySelectorAll('.stagger-child');
				children.forEach((child, index) => {
					setTimeout(() => {
						child.classList.add('revealed');
					}, index * 100);
				});

				// Unobserve after animation
				this.observer.unobserve(element);
			}
		}

		animateCounter(element) {
			const targetValue = parseInt(element.getAttribute('data-counter'));
			const duration = parseInt(element.getAttribute('data-duration') || '2000');
			const prefix = element.getAttribute('data-prefix') || '';
			const suffix = element.getAttribute('data-suffix') || '';
			
			if (!element.hasAttribute('data-counting')) {
				element.setAttribute('data-counting', 'true');
				this.countUp(element, 0, targetValue, duration, prefix, suffix);
				this.observer.unobserve(element);
			}
		}

		countUp(element, start, end, duration, prefix, suffix) {
			const range = end - start;
			const stepTime = Math.abs(Math.floor(duration / range));
			const startTime = new Date().getTime();
			const endTime = startTime + duration;

			const timer = setInterval(() => {
				const now = new Date().getTime();
				const remaining = Math.max((endTime - now) / duration, 0);
				const value = Math.round(end - (remaining * range));

				element.textContent = prefix + value.toLocaleString() + suffix;

				if (value >= end) {
					clearInterval(timer);
				}
			}, stepTime);
		}

		animateProgressBar(element) {
			const targetWidth = element.getAttribute('data-width') || '100%';
			const progressFill = element.querySelector('.progress-fill');
			
			if (progressFill && !element.hasAttribute('data-animated')) {
				element.setAttribute('data-animated', 'true');
				
				setTimeout(() => {
					progressFill.style.width = targetWidth;
				}, 200);
				
				this.observer.unobserve(element);
			}
		}

		handleCustomAnimations(element, ratio) {
			// Parallax effect for specific elements
			if (element.hasAttribute('data-parallax')) {
				const speed = parseFloat(element.getAttribute('data-parallax') || '0.5');
				const yPos = -(window.pageYOffset * speed);
				element.style.transform = `translateY(${yPos}px)`;
			}

			// Scale animation based on scroll position
			if (element.hasAttribute('data-scale')) {
				const maxScale = parseFloat(element.getAttribute('data-scale') || '1.1');
				const scale = 1 + ((maxScale - 1) * ratio);
				element.style.transform = `scale(${scale})`;
			}

			// Fade in based on scroll ratio
			if (element.hasAttribute('data-fade')) {
				element.style.opacity = Math.min(ratio * 2, 1);
			}
		}
	}

	// Smooth Parallax Class
	class SmoothParallax {
		constructor() {
			this.parallaxElements = document.querySelectorAll('[data-parallax]');
			
			if (this.parallaxElements.length > 0) {
				this.init();
			}
		}

		init() {
			// Check for reduced motion preference
			if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
				return;
			}

			this.handleScroll = this.throttle(this.handleScroll.bind(this), 16);
			window.addEventListener('scroll', this.handleScroll);
		}

		handleScroll() {
			const scrollY = window.pageYOffset;

			this.parallaxElements.forEach(element => {
				const rect = element.getBoundingClientRect();
				const elementTop = rect.top + scrollY;
				const elementHeight = element.offsetHeight;
				const windowHeight = window.innerHeight;

				// Only animate if element is in viewport
				if (rect.bottom >= 0 && rect.top <= windowHeight) {
					const speed = parseFloat(element.getAttribute('data-parallax') || '0.5');
					const yPos = -(scrollY - elementTop) * speed;
					
					// Apply transform with hardware acceleration
					element.style.transform = `translate3d(0, ${yPos}px, 0)`;
				}
			});
		}

		throttle(func, limit) {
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
		}
	}

	// Scroll Progress Indicator
	class ScrollProgress {
		constructor() {
			this.progressBar = document.querySelector('.scroll-progress');
			
			if (this.progressBar) {
				this.init();
			}
		}

		init() {
			this.updateProgress = this.throttle(this.updateProgress.bind(this), 16);
			window.addEventListener('scroll', this.updateProgress);
		}

		updateProgress() {
			const scrollTop = window.pageYOffset;
			const documentHeight = document.documentElement.scrollHeight - window.innerHeight;
			const scrollPercent = (scrollTop / documentHeight) * 100;
			
			this.progressBar.style.width = `${Math.min(scrollPercent, 100)}%`;
		}

		throttle(func, limit) {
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
		}
	}

	// Viewport Visibility Tracker
	class ViewportTracker {
		constructor() {
			this.trackedElements = document.querySelectorAll('[data-track-visibility]');
			
			if (this.trackedElements.length > 0) {
				this.init();
			}
		}

		init() {
			const options = {
				root: null,
				rootMargin: '0px',
				threshold: [0.25, 0.5, 0.75, 1.0]
			};

			this.observer = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					const element = entry.target;
					const visibilityThreshold = parseFloat(element.getAttribute('data-visibility-threshold') || '0.5');
					
					if (entry.intersectionRatio >= visibilityThreshold) {
						this.elementBecameVisible(element);
					}
				});
			}, options);

			this.trackedElements.forEach(el => {
				this.observer.observe(el);
			});
		}

		elementBecameVisible(element) {
			// Fire custom event
			const visibilityEvent = new CustomEvent('elementVisible', {
				detail: {
					element: element,
					id: element.id || '',
					className: element.className
				}
			});
			
			document.dispatchEvent(visibilityEvent);
			
			// Add visible class
			element.classList.add('is-visible');
			
			// One-time visibility tracking
			if (element.hasAttribute('data-track-once')) {
				this.observer.unobserve(element);
			}
		}
	}

	// Initialize when DOM is ready
	function domReady(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', fn);
		} else {
			fn();
		}
	}

	domReady(() => {
		// Initialize all observer components
		new AnimationObserver();
		new SmoothParallax();
		new ScrollProgress();
		new ViewportTracker();
		
		// Add observer loaded class
		document.body.classList.add('observer-loaded');
	});

	// Export for external access
	window.ZWObserver = {
		AnimationObserver,
		SmoothParallax,
		ScrollProgress,
		ViewportTracker
	};

})();