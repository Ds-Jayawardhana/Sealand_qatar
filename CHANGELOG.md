# Changelog — Sealand Qatar WordPress Theme

All notable changes to the custom theme will be documented in this file.
The project adheres to [Semantic Versioning](https://semver.org/).

---

## [1.3.0] - 2026-11-13

### Changed & Refined
- **Modern Calm Brand Typography:**
  - Transitioned from aggressive display weights to calm, architectural engineering typography: `DM Sans` (Headings, weights 500/600) + `Inter` (Body text, weights 400/500).
- **Eliminated AI/Neon Appearance:**
  - Completely stripped out neon teal, glowing cyan, glowing amber, multiple competing gradients, and glowing pulse dots.
  - Replaced with an understated, calm 2-tone palette: Deep Slate Navy (`#0F1E36`), Maritime Slate Accent (`#1E3A5F`), Crisp White (`#FFFFFF`), and Subtle Cool Gray Borders (`#E5E7EB`).
- **Minimalist, Simple Footer:**
  - Replaced crowded 4-column mega footer with a clean, centered minimal footer: brand mark, Salwa address, direct hotline, email, and copyright.
- **Operational Capabilities Text Reduction:**
  - Dramatically cut paragraph copy down to concise 3-bullet specification checklists per card (~15 words per division).
- **Real Imagery Integration:**
  - **Homepage Hero:** Real commercial container port vessel photograph (`hero-marine-port.jpg`) with matte dark scrim.
  - **6 Service Division Cards:** Real photographs integrated into every single card (`service-hydraulics.jpg`, `service-chandelling.jpg`, `service-engineering.jpg`, `service-fuel-injection.jpg`, `service-generators.jpg`, `service-navigation.jpg`).
  - **Salwa Facility Hub:** Real modern engineering workshop & warehouse photograph (`facility-salwa.jpg`).
- **Built Dedicated Services Pages:**
  - Created `page-services.php` (Services Overview Hub) with photography for all 6 divisions.
  - Created `page-service-detail.php` with technical specification tables, supported brands, and dedicated inquiry forms.
- **Responsive Optimization:**
  - Fully responsive grid layouts across mobile (<480px), tablet (768px-960px), and desktop.

---

## [1.2.0] - 2026-11-13

### Added
- **2026 Centered Architecture:**
  - Redesigned homepage layout with symmetrical, centered hierarchy for high visual balance.
  - Centered hero section with live status pill, bilingual Arabic/English headlines, and 4-column metric tiles.
  - Centered 6-division services grid with bulleted technical checklists.
  - Centered brand partner pills and Doha Salwa facility operational overview.
  - Centered lean 5-field RFQ procurement form with instant submission feedback.
- **2026 Scroll Animation Engine:**
  - Vanilla JS `IntersectionObserver` in `assets/js/main.js` with staggered delay (`data-delay`) and fade-up reveals.
  - Live pulse animations on status badge and floating WhatsApp button.
  - Hover elevation and border accent transitions on cards.
- **Content Condensation:**
  - Stripped unnecessary AI/marketing filler, emphasizing raw specs, sizes (1/8" to 12"), brands, and direct contact numbers.

---

## [1.1.0] - 2026-11-13

### Added
- **Official Brand Color Palette:**
  - Integrated into `:root` in `assets/css/custom.css` (`--color-brand-teal: #13948F`, `--color-steel-navy: #0B192C`, `--color-safety-amber: #EA580C`, `--color-action-gold: #D97706`).
  - Registered natively in `functions.php` via `editor-color-palette` for Gutenberg / Block Editor compatibility.
- **Master Navigation & Dropdown Support:**
  - Dynamic `wp_nav_menu` with nested `.sub-menu` styling for the 6 core service divisions.
  - Mobile hamburger toggle with accessible drawer state and nested inline submenus.
- **Clean Structure & Sitemap Execution:**
  - Structured pages for Home, About Us, Services (with 6 child divisions), Products, Brands, and Contact & RFQ.
- **Git Version Control & Tracking:**
  - Initialized repository with tailored `.gitignore` focused purely on theme and custom code.

---

## [1.0.0] - Initial Underscores Base
- Initial base theme setup generated from Underscores (`_s`).
