# Changelog — Sealand Qatar WordPress Theme

All notable changes to the custom theme will be documented in this file.
The project adheres to [Semantic Versioning](https://semver.org/).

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
