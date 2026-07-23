# Speedx Theme - Development Assumptions

## Overview
This document lists all assumptions made during the development of the Speedx theme.

## WordPress Environment

1. **WordPress Version**: Theme requires WordPress 6.4 or higher
2. **PHP Version**: Minimum PHP 8.1 required
3. **Database**: MySQL 5.7+ or MariaDB 10.3+
4. **Server**: Apache with mod_rewrite or Nginx with proper rewrite rules

## Plugin Dependencies

1. **Redux Framework**: 
   - Assumed to be installed as a separate plugin
   - Theme checks for Redux availability and degrades gracefully if not present
   - Redux opt_name will be `neomorph_options`

2. **WooCommerce**:
   - Optional dependency
   - Can be enabled/disabled via Redux options
   - Theme provides built-in compatibility but doesn't require it

3. **jQuery**:
   - Frontend uses jQuery 4.x (bundled locally)
   - Admin continues using WordPress core jQuery
   - No CDN dependencies

## Design System

1. **Neomorphic Design**: 
   - Soft UI with raised and inset shadows
   - Light and dark mode support
   - CSS variables for all design tokens

2. **Icons**:
   - Bootstrap Icons only (no Bootstrap CSS/JS)
   - Icons bundled locally in `assets/vendor/bootstrap-icons/`

3. **Typography**:
   - Primary font: Inter (system fallback chain provided)
   - Font files to be added in `assets/fonts/`

## Architecture

1. **Namespace**: All PHP classes use `Neomorph\` namespace
2. **Prefixes**:
   - Functions: `neomorph_`
   - CSS classes: `.neo-`
   - Meta keys: `_neomorph_`
   - Builder meta: `_neo_builder_`
   - REST API: `neomorph/v1`

3. **Module Pattern**: Each feature is a separate module class with `register()` method
4. **Singleton Kernel**: Global access via `Neomorph\Kernel::get_instance()`

## Security

1. **Nonces**: All AJAX and form submissions require nonce verification
2. **Capabilities**: User permissions checked before sensitive operations
3. **Escaping**: All output escaped using appropriate WordPress functions
4. **Sanitization**: All input sanitized before database storage
5. **SQL**: No direct database queries; using WordPress APIs only

## Performance

1. **Asset Loading**:
   - CSS loaded in head
   - JS loaded in footer with defer
   - Critical CSS inlined

2. **Caching**:
   - Dynamic CSS cached in uploads directory
   - Transients used for expensive queries
   - Object cache supported

3. **Images**:
   - Lazy loading enabled by default
   - Responsive images with srcset
   - WebP format preferred when available

## Accessibility

1. **Standards**: WCAG 2.1 AA compliance targeted
2. **Keyboard Navigation**: All interactive elements keyboard accessible
3. **Screen Readers**: ARIA labels where necessary
4. **Reduced Motion**: Respects user's motion preferences
5. **Skip Links**: Skip to main content link provided

## Internationalization

1. **Text Domain**: `neomorph`
2. **Translation Ready**: All user-facing strings wrapped in translation functions
3. **RTL Support**: Built-in RTL stylesheet support
4. **Date/Time**: Uses WordPress locale settings

## Browser Support

1. **Modern Browsers**: Chrome, Firefox, Safari, Edge (last 2 versions)
2. **Mobile**: iOS Safari, Chrome for Android
3. **Graceful Degradation**: Older browsers receive functional but non-neomorphic experience

## Development Workflow

1. **Version Control**: Git with semantic versioning
2. **Code Standards**: WordPress Coding Standards enforced
3. **Documentation**: Inline docs for all functions/classes
4. **Testing**: Manual testing checklist provided; automated tests planned

## Future Prompts Sequence

Based on project-outline.txt and prompt files, development will proceed in this order:

1. ✅ Prompt 01: Project Constitution (read)
2. ✅ Prompt 02: Theme Skeleton (current)
3. ⏳ Prompt 03: Basic Templates (header, footer, page, single)
4. ⏳ Prompt 04: Template Parts and Blog System
5. ⏳ Prompt 05: Redux Framework Integration
6. ⏳ Prompt 06: Dynamic CSS Engine
7. ⏳ Prompt 07: Dark Mode System
8. ⏳ Prompt 08: Custom Sidebars
9. ⏳ Prompt 09: Header Builder
10. ⏳ Prompt 10: Footer Builder
11. ⏳ Prompt 11: Page/Post Meta System
12. ⏳ Prompt 12: WooCommerce Integration
13. ⏳ Prompt 13: AJAX Partial Reload
14. ⏳ Prompt 14: AJAX Comments
15. ⏳ Prompt 15: Frontend Inline Editing
16. ⏳ Prompt 16: TinyMCE Integration
17. ⏳ Prompt 17: UI Component Library
18. ⏳ Prompt 18: Custom Login/Signup Pages
19. ⏳ Prompt 19: SEO Meta System
20. ⏳ Prompt 20: Performance Optimization
21. ⏳ Prompt 21: Security Hardening
22. ⏳ Prompt 22: Accessibility Enhancements
23. ⏳ Prompt 23: RTL and i18n
24. ⏳ Prompt 24: Documentation and Demo Content
25. ⏳ Prompt 25: Final Audit
26. ⏳ Prompt 26: Release Preparation

---
Last Updated: Prompt 02 - Skeleton Build
