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

	// 3. Real AJAX RFQ Form Submission Handler (marketing@sealandqatar.com & sales@sealandqatar.com)
	const rfqForms = document.querySelectorAll('.rfq-form');

	rfqForms.forEach(function (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();

			const submitBtn = form.querySelector('button[type="submit"]');
			const originalBtnHtml = submitBtn ? submitBtn.innerHTML : 'Submit';
			const statusEl = form.querySelector('.rfq-status') || form.parentElement.querySelector('.rfq-status');

			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.innerHTML = '<span>Transmitting RFQ to Sealand Desk...</span>';
			}

			if (statusEl) {
				statusEl.style.display = 'none';
				statusEl.className = 'rfq-status';
			}

			const formData = new FormData(form);
			formData.append('action', 'sealand_submit_rfq');
			if (window.sealand_ajax && window.sealand_ajax.nonce) {
				formData.append('nonce', window.sealand_ajax.nonce);
			}
			formData.append('page_url', window.location.href);

			const ajaxUrl = (window.sealand_ajax && window.sealand_ajax.ajax_url) ? window.sealand_ajax.ajax_url : '/wp-admin/admin-ajax.php';

			fetch(ajaxUrl, {
				method: 'POST',
				body: formData
			})
			.then(function (response) {
				return response.json();
			})
			.then(function (res) {
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.innerHTML = originalBtnHtml;
				}

				if (res && res.success) {
					const clientName = form.querySelector('input[name="rfq_name"]') ? form.querySelector('input[name="rfq_name"]').value : 'Customer';
					if (statusEl) {
						statusEl.innerHTML = `
							<div style="background: #E8F5E9; border-left: 4px solid #0F9B8E; color: #1B5E20; padding: 14px 18px; border-radius: 4px; font-size: 0.95rem; line-height: 1.5;">
								<strong style="color: #0A2A5E; font-size: 1.05rem; display: block; margin-bottom: 4px;">✓ Quotation Request Dispatched!</strong>
								Thank you <em>${clientName}</em>. Your inquiry has been routed to our commercial desks at <strong>marketing@sealandqatar.com</strong> &amp; <strong>sales@sealandqatar.com</strong>. Our duty technical team will review your specifications and reply within 60 minutes.
							</div>
						`;
						statusEl.style.display = 'block';
					}
					form.reset();
				} else {
					const errMsg = (res && res.data && res.data.message) ? res.data.message : 'An error occurred while submitting your inquiry. Please call +974 6607 3429.';
					if (statusEl) {
						statusEl.innerHTML = `
							<div style="background: #FFEBEE; border-left: 4px solid #D32F2F; color: #C62828; padding: 14px 18px; border-radius: 4px; font-size: 0.95rem; line-height: 1.5;">
								<strong>Submission Notice:</strong> ${errMsg}
							</div>
						`;
						statusEl.style.display = 'block';
					}
				}
			})
			.catch(function (err) {
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.innerHTML = originalBtnHtml;
				}
				if (statusEl) {
					statusEl.innerHTML = `
						<div style="background: #FFF3E0; border-left: 4px solid #E8871E; color: #E65100; padding: 14px 18px; border-radius: 4px; font-size: 0.95rem; line-height: 1.5;">
							Your request could not be sent online at this moment. Please email directly to <a href="mailto:sales@sealandqatar.com" style="color: #0A2A5E; font-weight: 700;">sales@sealandqatar.com</a> or call duty dispatch at <a href="tel:+97466073429" style="color: #0A2A5E; font-weight: 700;">+974 6607 3429</a>.
						</div>
					`;
					statusEl.style.display = 'block';
				}
			});
		});
	});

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

	// 5. Dynamic Mega Menu Hover Engine (Image, Title & URL Switching)
	const megaLinks = document.querySelectorAll('.main-navigation .mega-item-link');
	const megaImg = document.getElementById('mega-dynamic-img');
	const megaTitle = document.getElementById('mega-dynamic-title');
	const megaCardLink = document.getElementById('mega-dynamic-link');

	if (megaLinks.length > 0 && megaImg && megaTitle && megaCardLink) {
		// Preload division images for instant, flicker-free transitions
		megaLinks.forEach(function (link) {
			const imgSrc = link.getAttribute('data-img');
			if (imgSrc) {
				const pre = new Image();
				pre.src = imgSrc;
			}

			link.addEventListener('mouseenter', function () {
				const newImg = this.getAttribute('data-img');
				const newTitle = this.getAttribute('data-title');
				const newUrl = this.getAttribute('href');

				megaLinks.forEach(function (l) { l.classList.remove('is-hovered'); });
				this.classList.add('is-hovered');

				if (newImg && megaImg.getAttribute('src') !== newImg) {
					megaImg.style.opacity = '0.4';
					setTimeout(function () {
						megaImg.src = newImg;
						megaImg.style.opacity = '1';
					}, 90);
				}
				if (newTitle) {
					megaTitle.textContent = newTitle;
				}
				if (newUrl) {
					megaCardLink.setAttribute('href', newUrl);
				}
			});
		});
	}
});
