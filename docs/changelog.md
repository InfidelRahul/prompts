# Speedx Theme - Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added - Prompt 02: Theme Skeleton
- **Core Structure**
  - `style.css` - Complete theme header with metadata
  - `functions.php` - Minimal bootstrap loader
  - `index.php` - Main template fallback with loop
  - `theme.json` - Hybrid theme configuration with block editor support
  
- **Bootstrap System**
  - `inc/theme-bootstrap.php` - Main bootstrap file with constants
  - `inc/class-autoloader.php` - PSR-4 autoloader for Neomorph namespace
  - `inc/helpers.php` - Global helper functions (17 helpers)
  - `inc/Kernel.php` - Singleton kernel class for module coordination

- **Modules**
  - `Neomorph\Modules\Setup` - Theme setup, menus, image sizes
  - `Neomorph\Modules\Assets` - CSS/JS asset enqueuing
  - `Neomorph\Modules\Design_System` - CSS variables and design tokens

- **Design System**
  - Light mode color tokens
  - Dark mode color tokens
  - Shadow system (raised, inset, hover, active, disabled)
  - Border radius scale
  - Spacing scale
  - Typography scale
  - Transition timings
  - Container settings

- **Theme Support Features**
  - Title tag
  - Post thumbnails
  - Custom logo
  - Automatic feed links
  - HTML5 markup
  - Responsive embeds
  - Align wide
  - Editor styles
  - Block styles
  - Appearance tools
  - Custom background
  - Custom header

- **Navigation Menus**
  - Primary menu
  - Footer menu
  - Mobile menu
  - Social links menu

- **Image Sizes**
  - neo-card (400x300)
  - neo-card-large (800x600)
  - neo-hero (1920x800)
  - neo-hero-small (1200x500)
  - neo-product (600x600)
  - neo-product-thumb (150x150)
  - neo-thumb (200x200)
  - neo-avatar (100x100)

- **Asset Pipeline**
  - jQuery 4.x frontend (local)
  - Bootstrap Icons (local)
  - Modular CSS structure
  - Critical CSS inlining
  - Script localization with config

- **Accessibility**
  - Skip link structure
  - Reduced motion support
  - Semantic HTML foundation
  - ARIA-ready components

- **Internationalization**
  - Text domain: `neomorph`
  - Translation functions in helpers
  - RTL support prepared
  - Language directory created

- **Documentation**
  - `docs/feature-matrix.md` - Feature tracking
  - `docs/file-manifest.md` - Complete file listing
  - `docs/assumptions.md` - Development assumptions
  - `docs/changelog.md` - This file

- **Directory Structure**
  - `inc/Modules/` - Feature modules
  - `inc/TemplateTags/` - Template functions (empty)
  - `inc/Redux/` - Redux config (empty)
  - `inc/Builder/` - Builder logic (empty)
  - `inc/Ajax/` - AJAX handlers (empty)
  - `inc/FrontendEditor/` - Frontend editor (empty)
  - `inc/Seo/` - SEO system (empty)
  - `inc/Auth/` - Auth pages (empty)
  - `inc/WooCommerce/` - WooCommerce integration (empty)
  - `assets/css/` - Stylesheets
  - `assets/js/` - JavaScript
  - `assets/fonts/` - Font files
  - `assets/images/` - Images
  - `assets/icons/` - Icons
  - `assets/vendor/jquery/` - jQuery 4.x
  - `assets/vendor/bootstrap-icons/` - Bootstrap Icons
  - `template-parts/` - Template parts
  - `templates/` - Page templates
  - `redux/config/` - Redux configuration
  - `docs/` - Documentation
  - `languages/` - Translation files

### Changed
- N/A (Initial skeleton)

### Deprecated
- N/A

### Removed
- N/A

### Fixed
- N/A

### Security
- Nonce verification prepared in helper functions
- Capability checking structure in place
- Output escaping functions available
- Input sanitization helpers ready
- No direct database queries used

---

## [1.0.0] - 2025-01-XX

### Initial Release
- Theme skeleton complete
- Core modules implemented
- Design system tokens defined
- Asset pipeline configured
- Documentation started

---

## Version History Summary

| Version | Date | Status | Major Changes |
|---------|------|--------|---------------|
| 1.0.0 | TBA | In Development | Initial skeleton (Prompt 02) |

---

Last Updated: Prompt 02 - Skeleton Build
