/**
 * Sealand Qatar - Main Theme Interactions
 */

document.addEventListener('DOMContentLoaded', function () {
	// 1. Mobile Menu Toggle
	const menuToggleBtn = document.getElementById('menu-toggle-btn');
	const navWrapper = document.getElementById('nav-wrapper');

	if (menuToggleBtn && navWrapper) {
		menuToggleBtn.addEventListener('click', function () {
			const isOpen = navWrapper.classList.toggle('is-open');
			menuToggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});

		// Close nav when clicking a link
		const navLinks = navWrapper.querySelectorAll('a');
		navLinks.forEach(function (link) {
			link.addEventListener('click', function () {
				navWrapper.classList.remove('is-open');
				menuToggleBtn.setAttribute('aria-expanded', 'false');
			});
		});
	}

	// 2. Service Card Inquire Pre-fill and Smooth Scroll
	const serviceLinks = document.querySelectorAll('.service-link[data-service]');
	const rfqServiceSelect = document.getElementById('rfq-service');

	serviceLinks.forEach(function (link) {
		link.addEventListener('click', function (e) {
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

	// 3. Interactive RFQ Form Submission Simulation
	const rfqForm = document.getElementById('sealand-rfq-form');
	const rfqStatus = document.getElementById('rfq-status-message');

	if (rfqForm && rfqStatus) {
		rfqForm.addEventListener('submit', function (e) {
			e.preventDefault();

			const submitBtn = rfqForm.querySelector('.btn-submit-rfq');
			const originalBtnHtml = submitBtn.innerHTML;

			// Indicate loading
			submitBtn.disabled = true;
			submitBtn.innerHTML = '<span>Processing Dispatch Request...</span>';

			const clientName = document.getElementById('rfq-name').value || 'Customer';
			const companyName = document.getElementById('rfq-company').value || '';
			const serviceVal = rfqServiceSelect ? rfqServiceSelect.value : 'General Marine Support';

			setTimeout(function () {
				submitBtn.disabled = false;
				submitBtn.innerHTML = originalBtnHtml;

				rfqStatus.className = 'rfq-status success';
				rfqStatus.innerHTML = `
					<strong>✓ RFQ Received!</strong> Thank you <em>${clientName}</em> ${companyName ? '(' + companyName + ')' : ''}.
					Your inquiry for <strong>${serviceVal}</strong> has been logged. Our Doha Salwa duty engineer will respond within 60 minutes.
				`;
				rfqStatus.style.display = 'block';

				rfqForm.reset();
			}, 900);
		});
	}

	// 4. Header Scroll Shadow Enhancement
	const siteHeader = document.getElementById('masthead');
	if (siteHeader) {
		window.addEventListener('scroll', function () {
			if (window.scrollY > 30) {
				siteHeader.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
			} else {
				siteHeader.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
			}
		});
	}
});
