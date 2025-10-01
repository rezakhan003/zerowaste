/**
 * ZeroWaste Lifestyle Pro Navigation System
 * Modern, accessible, and performance-optimized navigation
 *
 * @package ZeroWaste_Lifestyle_Pro
 */

(function() {
	'use strict';

	// Modern DOM Ready function
	function domReady(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', fn);
		} else {
			fn();
		}
	}

	// Mobile Navigation Class
	class MobileNavigation {
		constructor() {
			this.menuToggle = document.querySelector('.menu-toggle');
			this.mobileMenu = document.querySelector('.mobile-menu');
			this.mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
			this.mobileMenuClose = document.querySelector('.mobile-menu-close');
			this.isOpen = false;
			
			if (this.menuToggle && this.mobileMenu) {
				this.init();
			}
		}

		init() {
			this.bindEvents();
			this.handleResize();
		}

		bindEvents() {
			// Toggle mobile menu
			this.menuToggle.addEventListener('click', (e) => {
				e.preventDefault();
				this.toggleMenu();
			});

			// Close mobile menu
			if (this.mobileMenuClose) {
				this.mobileMenuClose.addEventListener('click', (e) => {
					e.preventDefault();
					this.closeMenu();
				});
			}

			// Close menu when clicking overlay
			if (this.mobileMenuOverlay) {
				this.mobileMenuOverlay.addEventListener('click', () => {
					this.closeMenu();
				});
			}

			// Close menu on escape key
			document.addEventListener('keydown', (e) => {
				if (e.key === 'Escape' && this.isOpen) {
					this.closeMenu();
				}
			});

			// Handle window resize
			window.addEventListener('resize', () => this.handleResize());

			// Focus management for accessibility
			this.mobileMenu.addEventListener('keydown', (e) => this.handleKeyNavigation(e));
		}

		toggleMenu() {
			if (this.isOpen) {
				this.closeMenu();
			} else {
				this.openMenu();
			}
		}

		openMenu() {
			this.isOpen = true;
			
			// Update classes and attributes
			this.mobileMenu.classList.add('active');
			if (this.mobileMenuOverlay) {
				this.mobileMenuOverlay.classList.add('active');
			}
			
			// Update ARIA attributes
			this.menuToggle.setAttribute('aria-expanded', 'true');
			this.mobileMenu.setAttribute('aria-hidden', 'false');
			
			// Focus management
			const firstFocusable = this.mobileMenu.querySelector('a, button, [tabindex]:not([tabindex="-1"])');
			if (firstFocusable) {
				setTimeout(() => firstFocusable.focus(), 100);
			}
			
			// Prevent body scroll
			document.body.classList.add('mobile-menu-open');
			
			// Animate hamburger
			this.animateHamburger(true);
		}

		closeMenu() {
			this.isOpen = false;
			
			// Update classes and attributes
			this.mobileMenu.classList.remove('active');
			if (this.mobileMenuOverlay) {
				this.mobileMenuOverlay.classList.remove('active');
			}
			
			// Update ARIA attributes
			this.menuToggle.setAttribute('aria-expanded', 'false');
			this.mobileMenu.setAttribute('aria-hidden', 'true');
			
			// Return focus to toggle button
			this.menuToggle.focus();
			
			// Allow body scroll
			document.body.classList.remove('mobile-menu-open');
			
			// Animate hamburger
			this.animateHamburger(false);
		}

		handleResize() {
			// Close mobile menu on desktop breakpoint
			if (window.innerWidth >= 768 && this.isOpen) {
				this.closeMenu();
			}
		}

		handleKeyNavigation(e) {
			const focusableElements = this.mobileMenu.querySelectorAll(
				'a, button, [tabindex]:not([tabindex="-1"])'
			);
			const firstFocusable = focusableElements[0];
			const lastFocusable = focusableElements[focusableElements.length - 1];

			if (e.key === 'Tab') {
				// Trap focus within mobile menu
				if (e.shiftKey) {
					if (document.activeElement === firstFocusable) {
						e.preventDefault();
						lastFocusable.focus();
					}
				} else {
					if (document.activeElement === lastFocusable) {
						e.preventDefault();
						firstFocusable.focus();
					}
				}
			}
		}

		animateHamburger(isOpen) {
			const hamburgerLines = this.menuToggle.querySelectorAll('.hamburger-line');
			if (hamburgerLines.length === 3) {
				if (isOpen) {
					hamburgerLines[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
					hamburgerLines[1].style.opacity = '0';
					hamburgerLines[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
				} else {
					hamburgerLines[0].style.transform = 'none';
					hamburgerLines[1].style.opacity = '1';
					hamburgerLines[2].style.transform = 'none';
				}
			}
		}
	}

	// Sticky Header Class
	class StickyHeader {
		constructor() {
			this.header = document.querySelector('.site-header');
			this.scrollThreshold = 100;
			this.lastScrollY = window.scrollY;
			
			if (this.header) {
				this.init();
			}
		}

		init() {
			this.handleScroll = this.throttle(this.handleScroll.bind(this), 16);
			window.addEventListener('scroll', this.handleScroll);
		}

		handleScroll() {
			const currentScrollY = window.scrollY;
			
			if (currentScrollY > this.scrollThreshold) {
				this.header.classList.add('scrolled');
				
				// Hide header when scrolling down, show when scrolling up
				if (currentScrollY > this.lastScrollY && currentScrollY > 200) {
					this.header.classList.add('header-hidden');
				} else {
					this.header.classList.remove('header-hidden');
				}
			} else {
				this.header.classList.remove('scrolled', 'header-hidden');
			}
			
			this.lastScrollY = currentScrollY;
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

	// Dropdown Menu Class (for desktop)
	class DropdownMenu {
		constructor() {
			this.dropdowns = document.querySelectorAll('.main-navigation .menu-item-has-children');
			this.init();
		}

		init() {
			this.dropdowns.forEach(dropdown => {
				const link = dropdown.querySelector('a');
				const submenu = dropdown.querySelector('.sub-menu');
				
				if (link && submenu) {
					// Add accessibility attributes
					link.setAttribute('aria-haspopup', 'true');
					link.setAttribute('aria-expanded', 'false');
					submenu.setAttribute('aria-hidden', 'true');
					
					// Keyboard navigation
					link.addEventListener('keydown', (e) => {
						if (e.key === 'ArrowDown') {
							e.preventDefault();
							this.openDropdown(dropdown);
							const firstSubmenuItem = submenu.querySelector('a');
							if (firstSubmenuItem) firstSubmenuItem.focus();
						}
					});

					// Mouse events
					dropdown.addEventListener('mouseenter', () => this.openDropdown(dropdown));
					dropdown.addEventListener('mouseleave', () => this.closeDropdown(dropdown));
					
					// Close dropdown on escape
					submenu.addEventListener('keydown', (e) => {
						if (e.key === 'Escape') {
							this.closeDropdown(dropdown);
							link.focus();
						}
					});
				}
			});
		}

		openDropdown(dropdown) {
			const link = dropdown.querySelector('a');
			const submenu = dropdown.querySelector('.sub-menu');
			
			dropdown.classList.add('dropdown-open');
			link.setAttribute('aria-expanded', 'true');
			submenu.setAttribute('aria-hidden', 'false');
		}

		closeDropdown(dropdown) {
			const link = dropdown.querySelector('a');
			const submenu = dropdown.querySelector('.sub-menu');
			
			dropdown.classList.remove('dropdown-open');
			link.setAttribute('aria-expanded', 'false');
			submenu.setAttribute('aria-hidden', 'true');
		}
	}

	// Smooth Scroll for Anchor Links
	class SmoothScroll {
		constructor() {
			this.init();
		}

		init() {
			document.querySelectorAll('a[href^="#"]').forEach(anchor => {
				anchor.addEventListener('click', (e) => {
					const href = anchor.getAttribute('href');
					const target = document.querySelector(href);
					
					if (target && href !== '#') {
						e.preventDefault();
						
						const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
						const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;
						
						window.scrollTo({
							top: targetPosition,
							behavior: 'smooth'
						});
					}
				});
			});
		}
	}

	// Search Enhancement
	class SearchEnhancement {
		constructor() {
			this.searchForms = document.querySelectorAll('.search-form');
			this.init();
		}

		init() {
			this.searchForms.forEach(form => {
				const input = form.querySelector('input[type="search"]');
				
				if (input) {
					// Add modern placeholder
					if (!input.placeholder) {
						input.placeholder = 'Search zero-waste tips...';
					}
					
					// Enhanced search functionality could go here
					// e.g., autocomplete, search suggestions, etc.
				}
			});
		}
	}

	// Initialize all navigation components
	domReady(() => {
		new MobileNavigation();
		new StickyHeader();
		new DropdownMenu();
		new SmoothScroll();
		new SearchEnhancement();
		
		// Add loaded class for CSS animations
		document.body.classList.add('navigation-loaded');
	});

})();