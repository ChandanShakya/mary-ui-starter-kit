# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.1.0] - 2025-05-19
### Added
- **Configuration system**: Added `config/mary.php` for template customization
- **Brand customization**: `MARY_BRAND_NAME` and `MARY_BRAND_LOGO` environment variables
- **Feature flags**: `MARY_EMAIL_VERIFICATION` and `MARY_ADMIN_PANEL` to enable/disable features
- **Role customization**: `MARY_DEFAULT_ADMIN_ROLE` and `MARY_DEFAULT_USER_ROLE` environment variables
- **Default user customization**: All default user credentials now configurable via environment variables
- **Modular template structure**: Properly separated configuration from code

### Changed
- Updated `AppBrand` component to use dynamic configuration
- Refactored `routes/web.php` to conditionally load routes based on feature flags
- Updated all auth components to respect email verification feature flag
- Updated `DefaultUsersSeeder` to read from configuration

### Fixed
- Brand name hardcoded in multiple views - now uses config
- Default user credentials not customizable - now configurable via .env

### Security
- All environment-specific values now properly externalized

## [2.0.0] - 2025-05-19
### Added
- Laravel 13 base structure
- Livewire 4 with Volt scaffolding
- Mary UI 2.7 integration
- Spatie Roles and Permissions package
- Pre-installed auth flow with login and registration
- Role-based dashboard and middleware
- Developer tools: Pail, Pest, Pint, Sail
- Post-install automation via `composer.json` scripts
- `.env.example` with sane defaults
- PostgreSQL support out of the box

## [1.0.1] - 2025-05-19
### Fixed
- Changed `.env.example` to use SQLite by default.

## [1.0.0] - 2025-05-19
### Added
- Initial release
- Laravel 12 base structure
- Livewire 3 with Volt scaffolding
- Mary UI integration
- Spatie Roles and Permissions package
- Pre-installed auth flow with login and registration
- Role-based dashboard and middleware
- Developer tools: Pail, Pest, Pint, Sail
- Post-install automation via `composer.json` scripts
- `.env.example` with sane defaults
- PostgreSQL support out of the box