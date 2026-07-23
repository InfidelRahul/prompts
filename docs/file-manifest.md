# Speedx Theme - File Manifest

## Complete File Listing

This document tracks all files in the Speedx theme and their purpose.

## Root Files

| File | Purpose | Status |
|------|---------|--------|
| `style.css` | Theme header and main stylesheet | ✅ Created |
| `functions.php` | Theme bootstrap loader | ✅ Created |
| `index.php` | Main template fallback | ✅ Created |
| `theme.json` | Hybrid theme configuration | ✅ Created |
| `README.md` | Installation and usage docs | ⏳ Pending |
| `.gitignore` | Git ignore rules | ⏳ Pending |
| `.editorconfig` | Editor configuration | ⏳ Pending |

## inc/ Directory

### Core Bootstrap Files

| File | Purpose | Status |
|------|---------|--------|
| `inc/bootstrap.php` | Legacy bootstrap (deprecated) | ✅ Created |
| `inc/theme-bootstrap.php` | Main bootstrap file | ✅ Created |
| `inc/class-autoloader.php` | PSR-4 autoloader | ✅ Created |
| `inc/helpers.php` | Global helper functions | ✅ Created |
| `inc/Kernel.php` | Theme kernel singleton | ✅ Created |

### Modules

| File | Purpose | Status |
|------|---------|--------|
| `inc/Modules/Setup.php` | Theme setup and support | ✅ Created |
| `inc/Modules/Assets.php` | CSS/JS asset management | ✅ Created |
| `inc/Modules/Design_System.php` | Design tokens and CSS | ✅ Created |

### Future Module Directories

| Directory | Purpose | Status |
|-----------|---------|--------|
| `inc/TemplateTags/` | Reusable template functions | ⏳ Empty |
| `inc/Redux/` | Redux Framework config | ⏳ Empty |
| `inc/Builder/` | Header/Footer builder logic | ⏳ Empty |
| `inc/Ajax/` | AJAX handlers | ⏳ Empty |
| `inc/FrontendEditor/` | Frontend editing logic | ⏳ Empty |
| `inc/Seo/` | SEO meta system | ⏳ Empty |
| `inc/Auth/` | Custom login/signup | ⏳ Empty |
| `inc/WooCommerce/` | WooCommerce integration | ⏳ Empty |

## assets/ Directory

### CSS

| Directory | Purpose | Status |
|-----------|---------|--------|
| `assets/css/` | Main CSS files | ✅ Directory created |

#### Planned CSS Files
- `tokens.css` - Design system tokens
- `components.css` - UI component styles
- `utilities.css` - Utility classes
- `dark-mode.css` - Dark mode overrides
- `admin.css` - Admin styles

### JavaScript

| Directory | Purpose | Status |
|-----------|---------|--------|
| `assets/js/` | Main JS files | ✅ Directory created |

#### Planned JS Files
- `main.min.js` - Main theme script
- `ajax.min.js` - AJAX functionality
- `builder.min.js` - Builder frontend
- `editor.min.js` - Frontend editor
- `dark-mode.min.js` - Dark mode toggle

### Vendor

| Directory | Purpose | Status |
|-----------|---------|--------|
| `assets/vendor/jquery/` | jQuery 4.x | ✅ Directory created |
| `assets/vendor/bootstrap-icons/` | Bootstrap Icons | ✅ Directory created |

### Other Assets

| Directory | Purpose | Status |
|-----------|---------|--------|
| `assets/fonts/` | Custom fonts | ✅ Directory created |
| `assets/images/` | Theme images | ✅ Directory created |
| `assets/icons/` | Custom icons | ✅ Directory created |

## template-parts/ Directory

### Planned Template Parts

| File | Purpose | Status |
|------|---------|--------|
| `content.php` | Default content template | ⏳ Pending |
| `content-none.php` | No content found | ⏳ Pending |
| `header/` | Header parts | ⏳ Empty |
| `footer/` | Footer parts | ⏳ Empty |
| `navigation/` | Navigation parts | ⏳ Empty |

## templates/ Directory

### Planned Page Templates

| File | Purpose | Status |
|------|---------|--------|
| `templates/page-full-width.php` | Full width page | ⏳ Pending |
| `templates/page-landing.php` | Landing page | ⏳ Pending |
| `templates/page-left-sidebar.php` | Left sidebar page | ⏳ Pending |
| `templates/page-right-sidebar.php` | Right sidebar page | ⏳ Pending |
| `templates/page-blank.php` | Blank page | ⏳ Pending |

## redux/config/ Directory

### Planned Redux Config

| File | Purpose | Status |
|------|---------|--------|
| `redux/config/redux-config.php` | Redux configuration | ⏳ Pending |

## docs/ Directory

| File | Purpose | Status |
|------|---------|--------|
| `docs/feature-matrix.md` | Feature tracking | ✅ Created |
| `docs/file-manifest.md` | This file | ✅ Created |
| `docs/assumptions.md` | Development assumptions | ⏳ Pending |
| `docs/changelog.md` | Version history | ⏳ Pending |
| `docs/options.md` | Redux options docs | ⏳ Pending |
| `docs/page-meta.md` | Page meta fields | ⏳ Pending |
| `docs/builder-schema.md` | Builder JSON schema | ⏳ Pending |
| `docs/ajax-events.md` | AJAX events list | ⏳ Pending |
| `docs/rest-api.md` | REST API endpoints | ⏳ Pending |
| `docs/frontend-edit-fields.md` | Editable fields | ⏳ Pending |
| `docs/testing.md` | Testing guide | ⏳ Pending |

## languages/ Directory

| File | Purpose | Status |
|------|---------|--------|
| `languages/neomorph.pot` | Translation template | ⏳ Pending |

---
Last Updated: Prompt 02 - Skeleton Build
