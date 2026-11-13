# Changelog — Sealand Qatar WordPress Theme

All notable changes to the custom theme will be documented in this file.
The project adheres to [Semantic Versioning](https://semver.org/).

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
  - Bilingual Arabic (`سيرفيسز ماراين لاند سي`) and English headlines.
  - Amber CTA button (`#E8871E`) with chevron arrow + Sky Blue secondary button for 24/7 WhatsApp duty.
  - Overlapping floating 4-metric bar in Deep Navy (`#0A2A5E`): 20+ Years GCC Experience, 1/8" - 12" Crimping, 100% Genuine OEM Spares, 24/7 Mobile Dispatch.
- **Our Core Services (6 Clean Cards):**
  - Pure white background with 6 clean cards featuring real photograph thumbnails, Ocean Teal icon badges, Almarai headings, concise 3-bullet technical checklists in Lato, and "LEARN MORE" links.
- **Trusted by Operators. Driven by Excellence:**
  - Split 2-column section on Light Grey (`#F2F4F7`) featuring real Salwa facility photography (`facility-salwa.jpg`) with floating 24/7 mobilization badge, paired with a 6-pillar capabilities grid.
- **Industries We Serve:**
  - Modern dark card grid covering Offshore Oil & Gas, Commercial Shipping, Marine Infrastructure, Port Operations, and Industrial Power Generation.
- **Deep Navy Callout Banner:**
  - High-contrast banner with anchor icon, 24/7 dispatch reassurance, and Amber CTA button.
- **Get in Touch & Fast RFQ:**
  - Dual-column section on Light Grey (`#F2F4F7`) pairing a clean 5-field RFQ procurement form with an authoritative Contact Information Card detailing Salwa workshop hours, phone, email, and WhatsApp duty.
- **Deep Navy 4-Column Footer:**
  - Complete footer in `#0A2A5E` with brand logo, Arabic title, quick links, technical services list, Salwa headquarters address, 24/7 hotline, and legal copyright bar.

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

## [1.0.0] - Initial Underscores Base
- Initial base theme setup generated from Underscores (`_s`).
