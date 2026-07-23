# Speedx Theme

A modern neomorphic hybrid WordPress theme combining soft UI design with clean architecture.

## Features

- 🎨 **Neomorphic Design System** - Soft UI with raised and inset shadows
- 🌓 **Dark Mode** - Light, dark, and auto modes with per-page overrides
- 🛠️ **Redux Framework** - Comprehensive theme options panel (plugin required)
- 🏗️ **Drag & Drop Builders** - Header and footer builders (coming soon)
- ⚡ **AJAX Partial Reload** - Smooth page transitions without full reload
- ✏️ **Frontend Editing** - Inline content editing for permitted users
- 🛒 **WooCommerce Ready** - Optional WooCommerce integration
- ♿ **Accessible** - WCAG 2.1 AA compliant
- 🌍 **Translation Ready** - Full i18n and RTL support
- 📱 **Responsive** - Mobile-first design

## Requirements

- **WordPress**: 6.4 or higher
- **PHP**: 8.1 or higher
- **MySQL**: 5.7+ or MariaDB 10.3+

## Optional Dependencies

- **Redux Framework**: Install separately for theme options panel
- **WooCommerce**: For e-commerce functionality

## Installation

### From GitHub

1. Download the latest release from [Releases](https://github.com/InfidelRahul/speedx/releases)
2. Upload to `/wp-content/themes/speedx` directory
3. Activate in WordPress Admin → Appearance → Themes

### Using Git

```bash
cd wp-content/themes
git clone https://github.com/InfidelRahul/speedx.git
```

Then activate in WordPress admin.

## Documentation

See the `docs/` directory for detailed documentation:

- [Feature Matrix](docs/feature-matrix.md) - Implementation status
- [File Manifest](docs/file-manifest.md) - Complete file listing
- [Assumptions](docs/assumptions.md) - Development assumptions
- [Changelog](docs/changelog.md) - Version history

## Development Status

This theme is currently under active development. Current status:

- ✅ Theme skeleton complete
- ✅ Core modules implemented
- ✅ Design system tokens defined
- ⏳ Template hierarchy in progress
- ⏳ Redux integration pending
- ⏳ Builder features pending

## Theme Structure

```
speedx/
├── style.css              # Theme stylesheet
├── functions.php          # Bootstrap loader
├── index.php              # Main template
├── theme.json             # Block editor config
├── inc/                   # PHP classes and modules
│   ├── Kernel.php         # Theme kernel
│   ├── helpers.php        # Helper functions
│   └── Modules/           # Feature modules
├── assets/                # CSS, JS, images, fonts
├── template-parts/        # Reusable template parts
├── templates/             # Page templates
└── docs/                  # Documentation
```

## Coding Standards

This theme follows:
- WordPress Coding Standards
- PSR-4 autoloading
- Semantic versioning
- Keep a Changelog format

## Browser Support

- Chrome (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- Edge (last 2 versions)
- iOS Safari
- Chrome for Android

## License

GPL v2 or later - http://www.gnu.org/licenses/gpl-2.0.html

## Credits

- **Author**: Infidel Rahul
- **Icons**: Bootstrap Icons
- **jQuery**: jQuery 4.x (frontend only)

## Contributing

Contributions are welcome! Please read our contributing guidelines before submitting PRs.

## Support

For issues and feature requests, please use the [GitHub Issues](https://github.com/InfidelRahul/speedx/issues) page.

---

**Note**: This is a development version. Do not use on production sites until stable release.
