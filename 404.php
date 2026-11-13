<?php
/**
 * The template for displaying 404 pages (Vessel Off Navigational Course)
 *
 * Creative, modern, maritime-themed 404 error template for Sealand Marine Services Qatar.
 * Version: 2.5.0
 *
 * @package SealandQatar
 * @version 2.5.0
 */

get_header();
?>

	<main id="primary" class="site-main error-page-main">
		
		<section class="maritime-404-section">
			<div class="error-container">
				
				<!-- Radar Sonar Nautical Visual -->
				<div class="radar-visual-wrap" aria-hidden="true">
					<div class="radar-circle radar-outer"></div>
					<div class="radar-circle radar-mid"></div>
					<div class="radar-circle radar-inner"></div>
					<div class="radar-sweep"></div>
					<div class="radar-axis-x"></div>
					<div class="radar-axis-y"></div>
					<div class="radar-blip"></div>
					<div class="radar-center-code">404</div>
				</div>

				<!-- Error Status Badge -->
				<div class="error-status-badge">
					<span class="live-pulse-dot"></span>
					<span>NAV-ERROR 404 &bull; COORDINATES UNREACHABLE</span>
				</div>

				<!-- Main Titles -->
				<h1 class="error-hero-title">Vessel Off Navigational Course</h1>
				<p class="error-hero-desc">
					The waypoint or page you requested is outside Sealand Qatar&rsquo;s charted operational zone. 
					Let our technical team steer you back to safe harbor.
				</p>

				<!-- Navigational Coordinates Strip -->
				<div class="error-coords-strip">
					<span class="coord-item"><strong>LAT:</strong> 25.1872&deg; N</span>
					<span class="coord-divider">&bull;</span>
					<span class="coord-item"><strong>LONG:</strong> 51.5249&deg; E</span>
					<span class="coord-divider">&bull;</span>
					<span class="coord-item"><strong>SECTOR:</strong> Salwa Industrial &bull; Doha Commercial Ports</span>
				</div>

				<!-- Action Buttons -->
				<div class="error-actions-group">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-amber-cta">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
						<span>Return to Safe Harbor</span>
					</a>
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn-navy-outline">
						<span>Explore Marine Divisions &rarr;</span>
					</a>
				</div>

				<!-- 3 Quick Harbor Routes -->
				<div class="error-routes-grid">
					
					<a href="<?php echo esc_url( home_url( '/services/hydraulic-trading-services/' ) ); ?>" class="error-route-card">
						<div class="route-icon">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
						</div>
						<div class="route-info">
							<h4>Hydraulics &amp; Hoses</h4>
							<p>1/8" to 12" swaging, assemblies &amp; 24/7 mobile workshop dispatch.</p>
						</div>
					</a>

					<a href="<?php echo esc_url( home_url( '/services/ship-chandelling/' ) ); ?>" class="error-route-card">
						<div class="route-icon">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
						</div>
						<div class="route-info">
							<h4>Ship Chandelling</h4>
							<p>Deck, engine, safety stores &amp; provisions across all Qatar ports.</p>
						</div>
					</a>

					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="error-route-card">
						<div class="route-icon">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						</div>
						<div class="route-info">
							<h4>Doha Duty Office</h4>
							<p>Immediate 24/7 technical assistance: +974 6607 3429.</p>
						</div>
					</a>

				</div>

			</div>
		</section>

	</main><!-- #primary -->

<?php
get_footer();
