# Changelog — Sealand Qatar WordPress Theme

All notable changes to the custom theme will be documented in this file.
The project adheres to [Semantic Versioning](https://semver.org/).

---

## [2.6.1] - 2026-11-16

### Added & Fixed (Form Email Dispatcher to Marketing & Sales + Resilient Sub-Service Detail Page Engine)
- **Real-Time RFQ & Contact Form Dispatcher (`inc/rfq-handler.php`):**
  - Implemented asynchronous AJAX submission handler for all quote and contact forms across the website (`front-page.php`, `page-contact.php`, `page-products.php`, `page-service-detail.php`).
  - Automatically dispatches branded HTML inquiry emails simultaneously to BOTH client-specified email inboxes:
    1. `marketing@sealandqatar.com`
    2. `sales@sealandqatar.com`
  - Formatted responsive email template with Sealand Marine header, tabular client details (Name, Vessel/Company, Phone, Email, Division, Scope/Message, Submission Time, Page URL), and direct one-click email reply button.
  - Implemented **Database Lead Storage (`sealand_inquiry` CPT)** with WordPress Admin menu "Inquiries (RFQ)", ensuring zero leads are ever lost even if an email SMTP server encounters transient delivery issues.
  - Added anti-spam honeypot security verification and CSRF token nonces (`sealand_rfq_nonce`).
- **Resilient Multi-Tiered Sub-Service Detail Page Engine (`page-service-detail.php` & `inc/service-meta.php`):**
  - Resolved live site migration bug where creating sub-service pages with the "Service Detail Template" always fell back to showing Hydraulic Trading & Services.
  - Added multi-tiered resolution engine supporting:
    1. WP Admin explicit dropdown selector (`_sealand_service_key`).
    2. URL query parameter override (`?service=...`).
    3. Exact slug matching.
    4. Comprehensive slug alias dictionary (handling `-machining`, `-deck-stores`, `-services`, etc.).
    5. Intelligent regex keyword search across both the page title and URL slug (matching keywords: `chandel`, `engineer`, `fuel`, `generator`, `navigat`, `hydraul`).
    6. Default fallback.
  - Added "Sealand Service Division Selector" metabox to WordPress Page editor for seamless point-and-click division assignment on live sites.
  - Added missing email input field and honeypot field to `page-service-detail.php` RFQ sidebar.
- **Cache Invalidation:** Bumped `_S_VERSION` to `2.6.1` in `style.css` and `functions.php`.

---

## [2.6.0] - 2026-11-13

### Fixed & Changed (Purple Button Elimination & Ocean Teal Bottom CTA Section)
- **Eliminated Purple Visited Buttons (#1):**
  - Removed WordPress Underscores' default `a:visited { color: #800080; }` from `style.css` which was turning clicked/visited links and buttons purple.
  - Implemented comprehensive `:link, :visited, :hover, :focus, :active` overrides across all button and navigation classes (`.btn-amber-cta`, `.btn-amber-hero`, `.btn-secondary-hero`, `.btn-amber-callout`, `.btn-navy-outline`, `.btn-amber-submit`, `.mega-card-link`, `.mega-view-all-btn`, `.mega-item-link`, `.link-view-all`). Buttons now strictly retain their crisp white `#FFFFFF` or brand colors regardless of visited history.
- **Vibrant Ocean Teal Bottom CTA Section (#2):**
  - Restyled the bottom CTA banner (`.callout-teal-banner`) from dark navy to a rich **Ocean Teal gradient** (`linear-gradient(135deg, #0F9B8E 0%, #0C857A 45%, #08665E 100%)`) matching the user-approved brand palette ("Teal banner | Amber CTA").
  - Provides a distinct, high-contrast visual break between the page content and the Deep Navy `#0A2A5E` footer.
  - Enhanced with bold white headings (`#FFFFFF`), soft mint subheadings (`#E6F7F5`), and an amber CTA button with smooth white-hover transition.
- **Cache Invalidation:** Bumped `_S_VERSION` to `2.6.0` in `style.css` and `functions.php` to ensure immediate stylesheet reload.

---

## [2.5.1] - 2026-11-13

### Fixed (Eliminated Accidental Orange Canvas Leak)
- **Resolved CSS Nesting Syntax Error:**
  - Fixed a duplicate `html {` declaration at the top of `custom.css` and removed an orphaned declaration block below `.btn-amber-cta`.
  - Modern browser engines (Chrome/Safari) were parsing the orphaned declaration as nested inside `html { background: var(--color-amber); }`, causing the global browser canvas to render in amber orange (#E8871E) beyond the main container.
  - The entire page background is now properly restored to pure White (`#FFFFFF`) with Deep Navy (`#0A2A5E`) on bottom overscroll.
- **Cache Invalidation:** Bumped `_S_VERSION` to `2.5.1` to force immediate browser cache refresh.

---

## [2.5.0] - 2026-11-13

### Added & Fixed (Comprehensive Header Polish, Dynamic Mega Menu & Creative 404 Experience)
- **Header Overlap Resolution (#1):**
  - Overruled Underscores' default `.main-navigation { width: 100%; }` to `width: auto !important;`, preventing collision between logo/company name and primary navigation links.
  - Implemented flex layout with `flex-shrink: 0` on branding and CTA, plus tuned laptop spacing (`1025px - 1260px`) so `Home` and brand name never overlap across any viewport.
- **Sleek Horizontal "Get a Quote" Button (#2):**
  - Added `white-space: nowrap !important; flex-shrink: 0 !important;` and fixed height (`42px`), preventing the button from squishing into a boxed two-line layout.
- **Balanced 1-Line Services Titles (#3):**
  - Set `white-space: nowrap !important;` on all service links and names, ensuring no service title is split across 2-3 awkward lines.
- **Dynamic Image Switching & Clean Visual Card (#4):**
  - Engineered smooth JavaScript hover engine that instantly swaps the visual card image, division title, and explore link when hovering each of the 6 core services.
  - Preloaded division images for flicker-free transitions.
  - Removed description paragraph from the featured visual card as requested.
- **Wider, Calm & Modern Services Mega Menu (#5):**
  - Increased dropdown panel width to `980px` (with generous `gap: 34px; padding: 34px 38px; border-radius: 20px;`) for a spacious, modern, and uncluttered layout.
- **Bespoke Maritime-Themed 404 Page (#6):**
  - Built a custom `404.php` featuring an animated nautical radar sonar visual with concentric rings, radar sweep, and blinking waypoint beacon.
  - Displayed real navigational coordinates for Doha Commercial Port sector.
  - Provided 3 direct harbor route cards (Hydraulics, Ship Chandelling, 24/7 Duty Office) and dual action CTA buttons.
- **Cross-Device Responsive Optimization (#7):**
  - Adjusted hamburger menu toggle to trigger cleanly at `<= 1024px`, ensuring iPads, tablets, and small laptops receive an intuitive mobile drawer rather than cramped desktop navigation.
  - Polished mobile drawer with inline accordion view of all 6 services.
- **White Line Below Footer Removed (#8):**
  - Set `html { background-color: var(--color-navy); }` and configured `#page` as a flex column container with `min-height: 100vh;` and `.site-footer { margin-top: auto; margin-bottom: 0 !important; border-bottom: none !important; }`. This completely eliminates white overscroll or subpixel gaps below the navy footer.

---

## [2.4.1] - 2026-11-13

### Fixed (Services Dropdown Visibility & Theme Inheritance Bug)
- **Resolved Fatal Off-Screen Pushing (`style.css` `.main-navigation ul ul`):**
  - WordPress Underscores core CSS rules (`.main-navigation ul ul { position: absolute; left: -999em; }`) were inadvertently targeting the nested `<ul>` inside the mega menu, causing all service links to be rendered 999em off-screen.
  - Converted the columns to semantic `<div class="mega-vertical-list">` with direct `<a>` link elements, completely preventing any collision with theme `ul ul` styles.
  - Added high-specificity CSS resets (`position: static !important; left: auto !important; float: none !important; width: 100% !important; display: flex !important; flex-direction: column !important;`).
- **Added Comprehensive Mobile & Tablet Drawer Support:**
  - In responsive viewports (`<= 992px`), `.mega-dropdown-panel` now renders cleanly as an inline accordion section directly below the Services nav item with a sleek amber border accent.
  - Prevented `.mega-trigger-link` from prematurely closing the mobile drawer on tap.
- **Cache Invalidation:** Bumped `_S_VERSION` to `2.4.1` to force immediate reload of CSS and JS across all client browsers.

---

## [2.4.0] - 2026-11-13

### Changed (Services Mega Menu Dropdown)
- **Reference-Matched 3-Column Services Mega Menu Layout:**
  - Replaced flat/horizontal navigation dropdown with a rich, categorized 3-column Mega Menu exactly matching user-provided reference inspiration (`media_1794556206577_46c72068.jpg`).
  - **Category Columns:**
    - `WORKSHOP & ENGINEERING`: Vertical list including *Hydraulic Services & Hoses* (with `1/8" – 12"` tag), *Marine Engineering & Machining*, and *Diesel Fuel Injection Calibration*.
    - `FLEET & PORT SYSTEMS`: Vertical list including *Ship Chandelling & Deck Stores* (with `IMPA/ISSA` tag), *Generator Servicing & Standby*, *Navigation Radar & Electronics*, and direct *View All 6 Core Divisions &rarr;* link.
    - **Featured Visual Card (Right Side):** High-resolution photography of hydraulic workshop operations with subtle zoom hover effect, `FEATURED` badge, title, concise description, and `Explore Division &rarr;` link.
  - **Interaction & Polish:**
    - Parent navigation item displays clean dropdown chevron that rotates 180° on hover.
    - Active / hovered nav item highlights with warm rounded pill background (`#FFF7ED`) and amber brand text (`#E8871E`), directly mirroring the reference design.
    - Each menu link features soft horizontal slide (`transform: translateX(4px)`) and pill highlight on hover.
    - Floating panel engineered with rounded corners (`border-radius: 18px`), deep subtle elevation shadow (`rgba(10, 42, 94, 0.14)`), smooth ease-out entry animation, and an invisible 16px hover bridge preventing accidental closing.
    - Full responsive fallback ensuring clean vertical accordion navigation on tablet and mobile viewports.

---

## [2.3.0] - 2026-11-13

### Added (Complete Favicons & Comprehensive SEO Suite)
- **Universal Multi-Resolution Favicon Suite:**
  - Generated transparent, high-res favicons from official brand emblem: `favicon.ico` (multi-res 16, 32, 48), `favicon-16x16.png`, `favicon-32x32.png`, `favicon-48x48.png`, `apple-touch-icon.png` (180x180), `android-chrome-192x192.png`, `android-chrome-512x512.png`.
  - Created and deployed `site.webmanifest` in root and theme.
  - Linked all favicon and webmanifest assets in `<head>`.
- **Dynamic SEO Engine (`inc/seo.php`):**
  - Document title parts filter producing keyword-rich, localized titles across all 12 page routes.
  - Unique contextual meta descriptions and keyword tags for each section.
  - Canonical URL links (`<link rel="canonical">`) for duplicate content prevention.
  - Robots directives: `index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1`.
  - Geo meta tags for Doha, Qatar local ranking (`geo.region`, `geo.placename`, `geo.position`, `ICBM`).
  - Open Graph (OG) protocol tags for Facebook and LinkedIn with absolute image dimensions (1376x768).
  - Twitter summary_large_image card tags.
- **Schema.org JSON-LD Structured Data:**
  - Integrated `@graph` schema combining `LocalBusiness`, `MarineBusiness`, and `ProfessionalService` entities with full address, 24/7 hours, coordinates, contact points, and service catalog.
  - Added `WebSite` schema for search engine rich results.
- **Search Engine Discovery Assets:**
  - Standards-compliant `robots.txt` allowing crawler access and referencing sitemaps.
  - Standards-compliant `sitemap.xml` with priority levels and change frequencies for all 12 website pages.

---

## [2.2.1] - 2026-11-13

### Changed
- **Bespoke "Sealand" Hero Visual:**
  - Replaced generic port background with `hero-sealand-marine.jpg` — a vibrant, colorful commercial maritime photograph specifically embodying the "Sea and Land" (Sealand) operations: deep azure waters, modern container ship and offshore support vessel meeting the bustling sunny container port terminal, gantry cranes, and Doha coastline.
  - Adjusted `.hero-overlay` to a directional gradient (`linear-gradient(90deg, rgba(10,42,94,0.74) 0%, rgba(10,42,94,0.46) 55%, rgba(7,28,64,0.18) 100%)`) allowing the vivid colors of the vessel, ocean, and quayside to shine through on the right while maintaining crisp contrast for typography on the left.

---

## [2.2.0] - 2026-11-13

### Added & Refined (Full Interior Pages Suite)
- **About Us Page (`page-about.php`):**
  - High-impact page hero with port background and amber pretitle.
  - Two Decades of Maritime Excellence story paired with real Salwa engineering facility image.
  - 4-stat metrics ribbon (20+ Years Experience, 500+ Projects, 6 Technical Divisions, 24/7 Mobile Dispatch).
  - Four corporate pillars (Safety First, Speed & Reliability, Technical Excellence, Global Partnerships).
  - Modern callout banner linking to the RFQ system.
- **Services Hub Page (`page-services.php`):**
  - Updated to v2.1.0 clean card design without clipped badges.
  - Full-width hero, 6 distinct division cards with real commercial photography, one-line summaries, and direct inquiry links.
  - Berthside emergency mobile dispatch hotline callout.
- **Service Detail Template (`page-service-detail.php`):**
  - Dynamic template mapping all 6 child services with tailored descriptions and specification tables.
  - Clean 2-column layout: detailed technical specs table on left, sticky fast RFQ form on right.
  - Completely stripped of WhatsApp references and old styles.
- **Products & Supplies Page (`page-products.php`):**
  - Comprehensive catalog covering Hydraulic Components & Hoses, Deck & Engine Marine Stores (IMPA/ISSA), Diesel Fuel Injection Spares, and Generator Spares.
  - Quality assurance metrics bar (100% Genuine OEM Traceability, 1/8" to 12" In-Stock, Same Day Port Delivery).
  - Dedicated parts and supplies RFQ form with category selector.
- **Authorized Brands Page (`page-brands.php`):**
  - Showcase grid of 12 global principals: Eaton, IMM Hydraulics, Vitillo, Cast S.p.A., Bosch, Delphi, Denso, Zexel, Caterpillar, Cummins, Perkins, Yanmar.
  - Brand cards featuring country of origin badges, scope of supply, and stocked inventory items.
  - Traceability and zero-counterfeits commitment section.
- **Contact & Fast RFQ Page (`page-contact.php`):**
  - Dual-column architecture: comprehensive 5-field RFQ procurement form on the left.
  - Doha Operational Headquarters card on the right detailing Salwa workshop address, 24/7 hotline, direct email, counter hours, and Qatar commercial ports covered (Hamad, Ras Laffan, Mesaieed, Old Doha, Al Ruwais).

---

## [2.1.0] - 2026-11-13

### Fixed (14 Homepage Issues)
1. **Logo un-compressed** — increased to `height: 56px` with `object-fit: contain`, no squishing.
2. **No Arabic text** — removed all Arabic fonts, text, and `dir="rtl"` from header, hero, footer.
3. **Service card icons no longer clipped** — set `overflow: visible` on `.kedex-card`, removed `card-icon-badge` overlay approach. Clean card design.
4. **RFQ button height reduced** — compact `padding: 10px 22px` on `.btn-amber-cta`.
5. **Hero overlay reduced** — opacity lowered from `0.94` to `0.72`/`0.55` gradient, showing more of the colorful port photo.
6. **Stats bar repositioned** — moved from floating inside hero to a standalone `stats-bar-section` between hero and services with clean navy background and amber stat numbers.
7. **WhatsApp buttons removed** — stripped from header, hero, footer, and contact section. Professional enterprise presentation.
8. **Colorful imagery** — reduced overlays let real photo colors show through.
9. **Simpler text** — replaced bullet lists with short one-line descriptions on service cards; shortened hero copy.
10. **Reduced overlay opacities** — hero overlay, industry cards all set to lighter gradients.
11. **Re-confirmed fonts** — verified `Almarai` (headings 300/400/700/800) + `Lato` (body 300/400/700/900) in both `functions.php` enqueue and CSS variables.
12. **Blue/Teal color clash fixed** — section pretitles now use Amber (#E8871E) instead of Teal, avoiding blue-over-teal clash. Teal reserved for icon backgrounds only.
13. **Bigger font sizes** — base body `17px`, hero title `3.75rem`, section title `2.5rem`, card title `1.3rem`, card description `1rem`.
14. **Company name after logo** — added `<span class="brand-name-text">Sealand Marine Services</span>` next to logo in header with Almarai 800 weight.

---

## [2.0.0] - 2026-11-13

### Major Redesign from Zero (Kedex Maritime & GWC Logistics Inspiration)
- **Official Finalized Brand Color Palette (Image 4 Specification):**
  - **Primary Colors:** Deep Navy Blue (`#0A2A5E`) for headers, navigation, footer, dark banners, and stat cards; Ocean Teal (`#0F9B8E`) for sections, badges, and icons; Sky Blue (`#2E8BC0`) for gradients, hover states, and secondary links.
  - **Supporting & Accent:** Crisp White (`#FFFFFF`) background; Light Grey (`#F2F4F7`) for alternating sections; Amber (`#E8871E`) reserved strictly for primary CTA action buttons (Request RFQ, Submit, Callout); Charcoal (`#1C1C1C`) for main titles; Slate (`#5A6572`) for body typography and specifications.
  - Registered natively in `functions.php` via `editor-color-palette`.
- **Brand Typography System:**
  - **Headings & Titles:** `Almarai` (Weights 300, 400, 700, 800) Google Font.
  - **Body & Descriptions:** `Lato` (Weights 300, 400, 700, 900) Google Font.
- **Hero Section (Kedex Maritime Layout):**
  - High-impact commercial port container ship background (`hero-marine-port.jpg`) with deep navy gradient overlay (`rgba(10, 42, 94, 0.94)`).
  - Amber CTA button (`#E8871E`) with chevron arrow + Sky Blue secondary button.
  - Overlapping floating 4-metric bar in Deep Navy (`#0A2A5E`): 20+ Years GCC Experience, 1/8" - 12" Crimping, 100% Genuine OEM Spares, 24/7 Mobile Dispatch.
- **Our Core Services (6 Clean Cards):**
  - Pure white background with 6 clean cards featuring real photograph thumbnails, Almarai headings, concise technical summaries in Lato, and "LEARN MORE" links.
- **Trusted by Operators. Driven by Excellence:**
  - Split 2-column section on Light Grey (`#F2F4F7`) featuring real Salwa facility photography (`facility-salwa.jpg`) with floating 24/7 mobilization badge, paired with a 6-pillar capabilities grid.
- **Industries We Serve:**
  - Modern dark card grid covering Offshore Oil & Gas, Commercial Shipping, Marine Infrastructure, Port Operations, and Industrial Power Generation.
- **Deep Navy Callout Banner:**
  - High-contrast banner with anchor icon, 24/7 dispatch reassurance, and Amber CTA button.
- **Get in Touch & Fast RFQ:**
  - Dual-column section on Light Grey (`#F2F4F7`) pairing a clean 5-field RFQ procurement form with an authoritative Contact Information Card detailing Salwa workshop hours, phone, and email.
- **Deep Navy 4-Column Footer:**
  - Complete footer in `#0A2A5E` with brand logo, quick links, technical services list, Salwa headquarters address, 24/7 hotline, and legal copyright bar.

---

## [1.3.0] - 2026-11-13

### Changed & Refined
- Modern calm brand typography: `DM Sans` + `Inter`.
- Stripped neon colors; replaced with calm 2-tone palette.
- Minimalist footer and concise operational capabilities.
- Real imagery integration and dedicated service templates foundation.

---

## [1.2.0] - 2026-11-13

### Added
- Centered 2026 design architecture and scroll animation engine (`IntersectionObserver`).
- Hover elevation and border accent transitions on cards.
- Content condensation emphasizing raw specs, sizes (1/8" to 12"), and direct contact numbers.

---

## [1.1.0] - 2026-11-13

### Added
- Official brand color palette foundation and Gutenberg palette support.
- Master navigation and dropdown support for the 6 core services.
- Clean structure and sitemap execution.
