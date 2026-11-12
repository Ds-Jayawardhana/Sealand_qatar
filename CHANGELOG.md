# Changelog — Sealand Qatar WordPress Theme

All notable changes to the custom theme will be documented in this file.
The project adheres to [Semantic Versioning](https://semver.org/).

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
