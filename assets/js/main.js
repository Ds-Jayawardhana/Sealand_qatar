/**
 * Sealand Qatar - Main Theme Interactions & 2026 Animation Engine
 * Version: 1.2.0
 */

document.addEventListener('DOMContentLoaded', function () {
	
	// 1. 2026 Scroll Animation Engine (IntersectionObserver)
	const animatedElements = document.querySelectorAll('[data-animate]');
	
	if ('IntersectionObserver' in window && animatedElements.length > 0) {
		const observerOptions = {
			root: null,
			rootMargin: '0px 0px -40px 0px',
			threshold: 0.12
		};

		const animationObserver = new IntersectionObserver(function (entries, observer) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					const el = entry.target;
					const delay = el.getAttribute('data-delay');
					
					if (delay) {
						setTimeout(function () {
							el.classList.add('is-visible');
						}, parseInt(delay, 10));
					} else {
						el.classList.add('is-visible');
					}
					
					// Unobserve after animating in once
					observer.unobserve(el);
				}
			});
		}, observerOptions);

		animatedElements.forEach(function (el) {
			animationObserver.observe(el);
		});
	} else {
		// Fallback for older browsers
		animatedElements.forEach(function (el) {
			el.classList.add('is-visible');
		});
	}

	// 2. Mobile Menu Toggle
	const menuToggleBtn = document.getElementById('menu-toggle-btn');
	const navWrapper = document.getElementById('nav-wrapper');

	if (menuToggleBtn && navWrapper) {
		menuToggleBtn.addEventListener('click', function () {
			const isOpen = navWrapper.classList.toggle('is-open');
			menuToggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});

		const navLinks = navWrapper.querySelectorAll('a');
		navLinks.forEach(function (link) {
			link.addEventListener('click', function () {
				navWrapper.classList.remove('is-open');
				menuToggleBtn.setAttribute('aria-expanded', 'false');
			});
		});
	}

	// 3. Service Card Pre-fill & Scroll to RFQ
	const serviceLinks = document.querySelectorAll('.box-link[data-service]');
	const rfqServiceSelect = document.getElementById('rfq-service');

	serviceLinks.forEach(function (link) {
		link.addEventListener('click', function () {
			const targetService = this.getAttribute('data-service');
			if (rfqServiceSelect && targetService) {
				for (let i = 0; i < rfqServiceSelect.options.length; i++) {
					if (rfqServiceSelect.options[i].value === targetService) {
						rfqServiceSelect.selectedIndex = i;
						break;
					}
				}
			}
		});
	});

	// 4. Clean RFQ Form Handler
	const rfqForm = document.getElementById('sealand-rfq-form');
	const rfqStatus = document.getElementById('rfq-status-message');

	if (rfqForm && rfqStatus) {
		rfqForm.addEventListener('submit', function (e) {
			e.preventDefault();

			const submitBtn = rfqForm.querySelector('.btn-submit-clean');
			const originalBtnHtml = submitBtn.innerHTML;

			submitBtn.disabled = true;
			submitBtn.innerHTML = '<span>Processing RFQ...</span>';

			const clientName = document.getElementById('rfq-name').value || 'Customer';
			const companyName = document.getElementById('rfq-company').value || '';
			const serviceVal = rfqServiceSelect ? rfqServiceSelect.value : 'General Marine Support';

			setTimeout(function () {
				submitBtn.disabled = false;
				submitBtn.innerHTML = originalBtnHtml;

				rfqStatus.innerHTML = `
					<strong>✓ Request Received!</strong> Thank you <em>${clientName}</em> ${companyName ? '(' + companyName + ')' : ''}.
					Our Doha duty engineer will contact you regarding <strong>${serviceVal}</strong> within 60 minutes.
				`;
				rfqStatus.style.display = 'block';

				rfqForm.reset();
			}, 700);
		});
	}

	// 5. Header Scroll Shadow
	const siteHeader = document.getElementById('masthead');
	if (siteHeader) {
		window.addEventListener('scroll', function () {
			if (window.scrollY > 25) {
				siteHeader.style.boxShadow = '0 4px 18px rgba(11, 25, 44, 0.08)';
			} else {
				siteHeader.style.boxShadow = '0 2px 8px rgba(11, 25, 44, 0.05)';
			}
		});
	}
});
