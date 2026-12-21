# Mary UI Starter Kit for Laravel

A production-ready Laravel starter kit combining [Laravel Volt](https://livewire.laravel.com/docs/volt) with [Mary UI](https://github.com/robsontenorio/mary). It gives you a complete authentication system and role-based authorization powered by Spatie's Laravel Permission package.

## Using This Template

This repository is a GitHub template. Click **Use this template** on GitHub to create your own repository from it, then follow the installation steps below.

You can also create a new project with the Laravel installer:

```bash
laravel new my-app --using=chandanshakya/mary-ui-starter-kit
```

Or with Composer:

```bash
composer create-project chandanshakya/mary-ui-starter-kit my-app
```

## Features

- **Laravel 13+** - Built with the latest Laravel version
- **Laravel Volt** - Modern Livewire component authoring with PHP 8.4+ attributes
- **Mary UI** - UI components built on top of Tailwind CSS and DaisyUI
- **Authentication System** - Complete authentication flow including:
  - User registration
  - Login
  - Email verification (configurable)
  - Password recovery
- **Role-based Authorization** - User roles and permissions management using Spatie's Laravel Permission (role names configurable)
- **Admin Panel** - Ready-to-use admin interface for managing users, roles, and permissions (configurable)
- **Modern Frontend** - Tailwind CSS 4 with DaisyUI components
- **Vite** - Fast frontend tooling with hot module replacement

## Installation

### Manual setup

```bash
# Clone your new repository
git clone https://github.com/your-name/your-app.git
cd your-app

# Install PHP dependencies
composer install

# Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# Set up the database
touch database/database.sqlite
php artisan migrate --seed

# Install frontend dependencies
bun install

# Run the development server
php artisan serve
# In a separate terminal
bun run dev
```

## Configuration

All configurable options are in your `.env` file:

```env
# Brand Configuration
MARY_BRAND_NAME="My App"
MARY_BRAND_LOGO="/empty-user.png"
MARY_NAVBAR_CLASS="shadow-sm"

# Default User Credentials
MARY_DEFAULT_ADMIN_NAME="Admin User"
MARY_DEFAULT_ADMIN_EMAIL="admin@example.com"
MARY_DEFAULT_USER_NAME="Regular User"
MARY_DEFAULT_USER_EMAIL="user@example.com"
MARY_DEFAULT_PASSWORD="secure-password"

# Role Names (if you want custom role names)
MARY_DEFAULT_ADMIN_ROLE="admin"
MARY_DEFAULT_USER_ROLE="user"

# Feature Flags
# Disable email verification if you do not need it
MARY_EMAIL_VERIFICATION=false

# Disable admin panel if you do not need it
MARY_ADMIN_PANEL=false
```

### Configuration Options

| Option | Description | Default Value |
|--------|-------------|---------------|
| `MARY_BRAND_NAME` | Application name displayed in UI | `Mary UI Starter Kit` |
| `MARY_BRAND_LOGO` | Logo image path | `/empty-user.png` |
| `MARY_NAVBAR_CLASS` | CSS classes for the mobile navbar (must exist in your CSS build) | `shadow-sm` |
| `MARY_DEFAULT_ADMIN_NAME` | Default admin user name | `Admin User` |
| `MARY_DEFAULT_ADMIN_EMAIL` | Default admin user email | `admin@example.com` |
| `MARY_DEFAULT_USER_NAME` | Default regular user name | `Regular User` |
| `MARY_DEFAULT_USER_EMAIL` | Default regular user email | `user@example.com` |
| `MARY_DEFAULT_PASSWORD` | Password for default users | `password` |
| `MARY_DEFAULT_ADMIN_ROLE` | Role name for administrators | `admin` |
| `MARY_DEFAULT_USER_ROLE` | Role name for regular users | `user` |
| `MARY_EMAIL_VERIFICATION` | Enable/disable email verification | `true` |
| `MARY_ADMIN_PANEL` | Enable/disable admin panel | `true` |

Feature flags accept `true` and `false`. The admin panel works with or without email verification. When email verification is enabled, admin routes also require a verified email.

If you change the role names, run `php artisan migrate:fresh --seed`.

## Default User Credentials

After `php artisan migrate --seed`, two users are created. Their details come from the `.env` values above. With the default values:

| Role | Email | Password |
|------|-------|----------|
| Admin | `MARY_DEFAULT_ADMIN_EMAIL` (`admin@example.com`) | `MARY_DEFAULT_PASSWORD` (`password`) |
| User | `MARY_DEFAULT_USER_EMAIL` (`user@example.com`) | `MARY_DEFAULT_PASSWORD` (`password`) |

Change these values before you deploy to production.

## Project Structure

This template follows standard Laravel conventions with the following modular structure:

```
app/
├── Models/User.php              # User model with role/permission traits
├── View/Components/AppBrand.php # Dynamic brand component
├── Providers/AppServiceProvider.php
└── Http/Controllers/

config/
├── mary.php                     # Mary UI Starter Kit configuration
└── ...

routes/
├── web.php                      # Main routes (auth, dashboard, admin)
└── ...

resources/views/
├── layouts/
│   ├── app.blade.php           # Main layout with sidebar
│   └── empty.blade.php         # Layout for public and auth pages
├── livewire/
│   ├── auth/                   # Authentication components
│   ├── admin/                  # Admin panel components
│   ├── dashboard.blade.php
│   ├── profile.blade.php
│   └── landing.blade.php
└── ...

.github/
├── workflows/tests.yml         # GitHub Actions test workflow
├── ISSUE_TEMPLATE/             # Issue templates
└── PULL_REQUEST_TEMPLATE.md
```

## Development

For a streamlined development experience, you can use the provided `dev` command:

```bash
composer dev
```

This runs these tasks at the same time:

- Laravel development server
- Queue worker
- Laravel Pail for log monitoring
- Vite development server with hot module replacement

## Testing

```bash
php artisan test
```

## Deployment

The template includes a generic `vercel.json` and `api/index.php` for Vercel. Set your application values in the Vercel project settings, not in `vercel.json`. Required variables include `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, and your database connection. Keep `APP_DEBUG=false` in production.

## Architecture & Extensibility

### Adding New Admin Pages

1. Create a new Livewire component in `resources/views/livewire/admin/`
2. Add a route in `routes/web.php` under the admin middleware group
3. Add a menu item in `resources/views/layouts/app.blade.php`

### Adding New Permissions

1. Add permission names in `database/seeders/RolesAndPermissionsSeeder.php`
2. Run `php artisan permission:cache-reset`
3. Assign permission to roles as needed

### Custom User Model

The User model at `app/Models/User.php` includes:
- `HasApiTokens` - For API authentication
- `HasFactory` - For factory-based testing
- `HasRoles` - From Spatie Permission
- `Notifiable` - For notifications

To customize:
- Add additional fillable attributes to the `#[Fillable]` attribute
- Add custom casts to the `casts()` method
- Add relationships or methods as needed

## Requirements

- PHP 8.4+
- Composer
- Node.js 22.12+ and Bun (or NPM)

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) before you submit a Pull Request.

## Security Vulnerabilities

If you discover a security vulnerability within this starter kit, please send an e-mail to Chandan Shakya via [email@chandanshakya.com.np](mailto:email@chandanshakya.com.np). All security vulnerabilities will be promptly addressed.

## License

The Mary UI Starter Kit is open-source software licensed under the [MIT license](LICENSE).
