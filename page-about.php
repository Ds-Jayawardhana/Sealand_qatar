<?php
/**
 * Template Name: About Us Template
 *
 * @package SealandQatar
 * @version 2.1.0
 */

get_header();
$assets_uri = get_template_directory_uri() . '/assets/images/';
?>

<main id="primary" class="site-main">

	<!-- Hero Banner -->
	<section class="page-hero" style="background-image: url('<?php echo esc_url( $assets_uri . 'hero-marine-port.jpg' ); ?>');">
		<div class="page-hero-overlay"></div>
		<div class="section-container page-hero-content">
			<span class="section-pretitle" style="color:var(--color-amber);">WHO WE ARE</span>
			<h1 class="page-hero-title">About Sealand Marine Services</h1>
			<p class="page-hero-desc">Premier marine engineering, ship chandelling, and hydraulic solutions provider in Doha, Qatar.</p>
		</div>
	</section>

	<!-- Company Overview -->
	<section style="padding:90px 0;">
		<div class="section-container">
			<div class="trusted-grid">
				<div class="trusted-media-wrap" data-animate="fade-up">
					<div class="trusted-img-box">
						<img src="<?php echo esc_url( $assets_uri . 'facility-salwa.jpg' ); ?>" alt="Sealand Workshop" loading="lazy">
					</div>
				</div>
				<div class="trusted-content-wrap" data-animate="fade-up">
					<span class="section-pretitle">OUR STORY</span>
					<h2 class="section-title">Maritime Excellence Since 2014</h2>
					<p class="section-lead">
						Established in 2014 in Doha's Salwa Industrial Area, Sealand Marine Services has grown to become one of Qatar's most trusted providers of integrated marine and industrial solutions.
					</p>
					<p class="section-lead">
						We operate a fully equipped workshop with 1/8" to 12" crimping presses, precision lathes, and calibration benches. Our mobile emergency fleet serves all Qatar commercial ports 24 hours a day, 365 days a year.
					</p>
					<p class="section-lead">
						As authorized distributors for leading global brands including Eaton, IMM Hydraulics, Cast S.p.A., and Bosch, we guarantee 100% genuine OEM parts with full traceability.
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Key Facts -->
	<section class="stats-bar-section">
		<div class="section-container">
			<div class="hero-stats-box" data-animate="fade-up">
				<div class="stat-card">
					<span class="stat-number">12+</span>
					<span class="stat-label">Years Experience</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">500+</span>
					<span class="stat-label">Projects Completed</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">6</span>
					<span class="stat-label">Technical Divisions</span>
				</div>
				<div class="stat-card">
					<span class="stat-number">24/7</span>
					<span class="stat-label">Emergency Dispatch</span>
				</div>
			</div>
		</div>
	</section>

	<!-- Mission & Vision -->
	<section style="padding:90px 0; background:var(--color-light-grey);">
		<div class="section-container">
			<div class="section-header-centered" data-animate="fade-up">
				<span class="section-pretitle">OUR VALUES</span>
				<h2 class="section-title">Mission &amp; Vision</h2>
			</div>

			<div class="pillars-grid" style="max-width:900px; margin:0 auto;" data-animate="fade-up">
				<div class="pillar-item">
					<div class="pillar-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
					</div>
					<div class="pillar-text">
						<h4>Safety First</h4>
						<p>Strict adherence to SOLAS and classification society standards across all operations.</p>
					</div>
				</div>
				<div class="pillar-item">
					<div class="pillar-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
					</div>
					<div class="pillar-text">
						<h4>Speed & Reliability</h4>
						<p>60-minute response commitment and same-day port turnaround for critical requests.</p>
					</div>
				</div>
				<div class="pillar-item">
					<div class="pillar-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15H3a2 2 0 0 1 0-4h.09"/></svg>
					</div>
					<div class="pillar-text">
						<h4>Technical Excellence</h4>
						<p>Certified engineers, precision equipment, and genuine OEM parts on every job.</p>
					</div>
				</div>
				<div class="pillar-item">
					<div class="pillar-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
					</div>
					<div class="pillar-text">
						<h4>Global Partnerships</h4>
						<p>Direct authorized partnerships with world-leading OEM manufacturers.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA Banner (Ocean Teal Palette Matched) -->
	<section class="callout-teal-banner">
		<div class="section-container">
			<div class="callout-flex" data-animate="fade-up">
				<div class="callout-text-wrap">
					<h3 class="callout-heading">Ready to Work With Us?</h3>
					<p class="callout-sub">Get in touch for a consultation or technical quote.</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/#rfq' ) ); ?>" class="btn-amber-callout">Request a Quote &rarr;</a>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
