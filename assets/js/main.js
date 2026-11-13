/**
 * Sealand Marine Services Qatar - Main Theme Interactions & Animation Engine
 * Version: 2.0.0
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

		// Close mobile navigation drawer when actual destination links are clicked
		const navLinks = navWrapper.querySelectorAll('a:not(.mega-trigger-link)');
		navLinks.forEach(function (link) {
			link.addEventListener('click', function () {
				navWrapper.classList.remove('is-open');
				menuToggleBtn.setAttribute('aria-expanded', 'false');
			});
		});
	}

	// 3. RFQ Form Submission Handler
	const rfqForm = document.getElementById('sealand-rfq-form');
	const rfqStatus = document.getElementById('rfq-status-message');

	if (rfqForm && rfqStatus) {
		rfqForm.addEventListener('submit', function (e) {
			e.preventDefault();

			const submitBtn = rfqForm.querySelector('button[type="submit"]');
			const originalBtnHtml = submitBtn.innerHTML;

			submitBtn.disabled = true;
			submitBtn.innerHTML = '<span>Processing RFQ...</span>';

			const clientName = document.getElementById('rfq-name').value || 'Customer';
			const companyName = document.getElementById('rfq-company').value || '';
			const rfqServiceSelect = document.getElementById('rfq-service');
			const serviceVal = rfqServiceSelect ? rfqServiceSelect.value : 'Marine Technical Service';

			setTimeout(function () {
				submitBtn.disabled = false;
				submitBtn.innerHTML = originalBtnHtml;

				rfqStatus.innerHTML = `
					<strong>✓ RFQ Received Successfully!</strong> Thank you <em>${clientName}</em> ${companyName ? '(' + companyName + ')' : ''}.
					Our Doha duty engineering team has received your request regarding <strong>${serviceVal}</strong> and will contact you within 60 minutes.
				`;
				rfqStatus.style.display = 'block';

				rfqForm.reset();
			}, 700);
		});
	}

	// 4. Header Scroll Shadow Effect
	const siteHeader = document.getElementById('masthead');
	if (siteHeader) {
		window.addEventListener('scroll', function () {
			if (window.scrollY > 30) {
				siteHeader.style.boxShadow = '0 6px 20px rgba(10, 42, 94, 0.08)';
			} else {
				siteHeader.style.boxShadow = '0 2px 10px rgba(10, 42, 94, 0.04)';
			}
		});
	}
});
