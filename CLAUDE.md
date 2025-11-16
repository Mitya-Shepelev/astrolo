# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Documentation Policy

**IMPORTANT:** All documentation files created during development MUST be moved to the `docs/` directory after creation.

- Create documentation in the project root initially (for easy editing)
- After completion, move to `docs/` directory: `mv FILENAME.md docs/`
- Update any references to the documentation in other files
- Keep `CLAUDE.md` and `README.md` in the root
- Add entry to `docs/README.md` with brief description

**Example:**
```bash
# After creating LOCALIZATION_GUIDE.md
mv LOCALIZATION_GUIDE.md docs/LOCALIZATION_GUIDE.md
```

**Existing Documentation:**
- `docs/LOCALIZATION_GUIDE.md` - Comprehensive multilingual system guide (Russian/English)
- `docs/README.md` - Documentation index and overview

## Project Overview

This is a comprehensive astrology consultation platform built with Laravel 10, supporting multiple user types: end users, astrologers, and administrators. The platform offers live consultations (chat/call), kundali matching, horoscope generation, e-commerce (astro mall, puja services, courses), and AI-powered astrology features.

## Environment Setup

**PHP Version:** 8.3 (requires PHP 8.1+)
**Framework:** Laravel 10.0
**Database:** MySQL
**Server:** Apache 2.4 (WAMP on Windows)

### Initial Setup

```bash
# Install dependencies (use --ignore-platform-req=php for PHP 8.3)
composer install --ignore-platform-req=php

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Required PHP Extensions

Ensure these extensions are enabled in `php.ini`:
- `extension=sodium` (critical for encryption)
- `extension=curl`
- `extension=gd`
- `extension=mbstring`
- `extension=openssl`
- `extension=pdo_mysql`

### Apache Configuration

This project requires Apache 2.4+ syntax in `.htaccess`:
- Use `Require all denied` instead of old Apache 2.2 syntax (`Order allow,deny`)
- Ensure `mod_rewrite` is enabled

## Architecture

### Multi-Interface Structure

The application has three distinct interfaces, each with separate authentication:

1. **Admin Panel** (`/admin/*`)
   - Controllers: `app/Http/Controllers/Admin/`
   - Views: `resources/views/pages/`
   - Manages platform configuration, astrologers, users, payments, content

2. **Astrologer Portal** (`/astrologer/*`)
   - Controllers: `app/Http/Controllers/frontend/Astrologer/`
   - Views: `resources/views/frontend/astrologers/`
   - Astrologer dashboard, availability, earnings, chat/call handling

3. **User Frontend** (`/`)
   - Controllers: `app/Http/Controllers/frontend/`
   - API Controllers: `app/Http/Controllers/API/User/`
   - Views: `resources/views/frontend/pages/`
   - User-facing features: consultations, kundali, shopping

### Route Structure

Routes are separated by purpose:
- `routes/api.php` - API endpoints (JWT authenticated, no CSRF)
- `routes/web.php` - Admin panel routes
- `routes/website.php` - User and astrologer web routes

### Authentication System

**Multiple Authentication Guards:**
- **Admin:** Session-based, standard Laravel auth
- **Astrologer:** Custom session with `astroauthcheck()` helper
- **User (API):** JWT tokens via `php-open-source-saver/jwt-auth`

Check authentication:
```php
// Admin
auth()->check()

// Astrologer
astroauthcheck() // returns array with astrologerId or false

// User API
$user = authcheck() // Custom helper, checks JWT token
```

### Model Organization

Models are namespaced by domain:
- `App\Models\AdminModel\*` - Admin-specific models
- `App\Models\AstrologerModel\*` - Astrologer entities (skills, categories, blogs)
- `App\Models\UserModel\*` - User entities (kundali, reports, wallets)
- `App\Models\*` - Shared models (User, Astrologer, Chat, etc.)

### Key Integrations

**External APIs:**
- **Vedic Astro API** (`https://api.vedicastroapi.com/v3-json/`)
  - Panchang data, horoscope calculations, kundali reports
  - API key stored in `systemflag` table as `vedicAstroAPI`
  - All calls use `Http::withoutVerifying()` (SSL disabled for development)

**Real-time Communications:**
- **Agora** - Video/audio calls (see `app/AgoraToken/`)
- **Firebase** - Push notifications (FCM), configured via `kreait/firebase-php`

**Payment Gateways:**
- Multiple providers in `app/paygate/Service/` and `app/Service/`
- Razorpay, PayPal, Paytm, Stripe, CoinGate, Instamojo, etc.

### Helper Functions

Critical helpers in `app/Support/app-helpers.php`:
- `astroauthcheck()` - Verify astrologer authentication
- `authcheck()` - Verify user JWT token
- `getToken()` - Extract JWT from request
- Session and token management utilities

## Development Commands

### Running the Application

```bash
# Start Apache/MySQL via WAMP interface
# Access: http://astrolo.local/ (ensure hosts file and vhost configured)
```

### Database Operations

```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh migration (WARNING: drops all tables)
php artisan migrate:fresh

# Seed database
php artisan db:seed
```

### Testing

```bash
# Run all tests
php artisan test
# OR
./vendor/bin/phpunit

# Run specific test file
./vendor/bin/phpunit tests/Feature/ExampleTest.php

# Run specific test method
./vendor/bin/phpunit --filter testBasicTest
```

### Code Quality

```bash
# Format code with Laravel Pint
./vendor/bin/pint

# Check formatting without changes
./vendor/bin/pint --test
```

### Artisan Commands

```bash
# Generate IDE helper files (barryvdh/laravel-ide-helper)
php artisan ide-helper:generate
php artisan ide-helper:models
php artisan ide-helper:meta

# Clear application cache
php artisan cache:clear

# View all routes
php artisan route:list

# View specific route details
php artisan route:list --path=api/astrologer
```

## Security Considerations

### Critical Security Notes

1. **SQL Injection Prevention**
   - NEVER concatenate user input in `whereRaw()` or `DB::raw()`
   - Use parameterized queries: `whereRaw('field = ?', [$value])`
   - Or use Laravel's query builder: `where('field', '=', $value)`

2. **CSRF Protection**
   - Web routes have CSRF enabled by default
   - API routes (`routes/api.php`) are CSRF-exempt
   - Some admin endpoints in `app/Http/Middleware/VerifyCsrfToken.php` are excluded (security risk)

3. **File Uploads**
   - Many controllers use `base64_decode()` for image uploads
   - Ensure validation of file types, sizes, and extensions
   - Store uploaded files outside webroot when possible

4. **SSL Certificate Handling**
   - Development uses `Http::withoutVerifying()` for external API calls
   - **Production:** Configure proper CA certificates instead

### Authentication Token Flow

**User API Flow:**
1. User logs in → `POST /api/login`
2. Receives JWT token
3. Subsequent requests include: `Authorization: Bearer {token}`
4. Token validated via `authcheck()` helper

**Astrologer Web Flow:**
1. Astrologer logs in → `POST /astrologer/verifyAstrologerOTP`
2. Session created with `astrotoken`
3. Each request checks `astroauthcheck()`

## Database Schema Patterns

### Key Tables

- `users` - End users (roleId=3 in user_roles)
- `astrologers` - Astrologer profiles, availability, rates
- `systemflag` - System configuration (key-value store)
- `kundali` - User birth charts
- `chatrequest` / `callrequest` - Live consultation sessions
- `user_wallets` - User balance and transactions
- `astrologer_wallets` - Astrologer earnings

### Common Patterns

**Status Fields:**
- `isActive` (boolean) - Soft activation flag
- `isDelete` (boolean) - Soft delete flag
- Check both in queries: `where('isActive', true)->where('isDelete', false)`

**Comma-Separated IDs:**
- Skills, categories, languages stored as CSV in single column
- Example: `astrologers.allSkill = "1,5,12"`
- Convert with: `explode(',', $astrologer->allSkill)`
- Query with: `whereRaw('FIND_IN_SET(?, column)', [$id])`

## Common Development Tasks

### Adding a New Payment Gateway

1. Create service in `app/paygate/Service/` or `app/Service/`
2. Implement payment initialization and callback handling
3. Add configuration to `systemflag` table
4. Update payment controller: `app/Http/Controllers/API/User/PaymentController.php`

### Adding New Astrologer Feature

1. Create controller in `app/Http/Controllers/API/Astrologer/`
2. Add routes to `routes/api.php` with appropriate prefix
3. Ensure JWT middleware if needed
4. Add corresponding model if new table required

### Modifying Kundali Reports

- Primary controller: `app/Http/Controllers/API/User/KundaliController.php`
- Uses session caching: check for session key before API call
- External API: VedicAstroAPI
- Session key pattern: `kundali_report_{id}_{lang}`

## Front-end Assets

Views are Blade templates with separate layouts per interface:
- Admin: `resources/views/layouts/`
- Astrologer: `resources/views/frontend/astrologers/layout/`
- User: `resources/views/frontend/layout/`

## Debugging

### Common Issues

**500 Error with .htaccess:**
- Check Apache version compatibility
- Ensure Apache 2.4 syntax: `Require all denied` not `Order deny,allow`

**SSL Certificate Errors:**
- Development: Uses `Http::withoutVerifying()`
- Production: Configure curl CA bundle in `php.ini`

**Composer Install Hangs:**
- Normal for 175+ packages, takes 5-10 minutes
- Generating optimized autoloader is CPU-intensive

**Missing Controller Errors:**
- Run `composer dump-autoload`
- Clear config: `php artisan config:clear`

### Logging

```php
// Add logging for debugging
\Log::info('Debug message', ['context' => $data]);
\Log::error('Error occurred', ['exception' => $e]);

// View logs
tail -f storage/logs/laravel.log
```

## API Response Format

Standard JSON response pattern:
```php
return response()->json([
    'recordList' => $data,      // or 'message' for simple responses
    'status' => 200,
    'totalRecords' => $count    // for paginated responses
], 200);
```

Error responses:
```php
return response()->json([
    'error' => true,
    'message' => $e->getMessage(),
    'status' => 500
], 500);
```

## Important Constants

Defined in `config/constants.php`:
- `DAILY_HORSCOPE = 1`
- `WEEKLY_HORSCOPE = 2`
- `YEARLY_HORSCOPE = 3`
- `CALL_TYPE['AUDIO_CALL_TYPE'] = 10`
- `CALL_TYPE['VIDEO_CALL_TYPE'] = 11`
- `DEFAULT_CALL_DURATION = 300` (seconds)

Access via: `config('constants.DAILY_HORSCOPE')`

## Localization (Мультиязычность)

**Supported Languages:**
- Russian (ru) - default
- English (en) - fallback

**Configuration:**
- Package: `mcamara/laravel-localization`
- Config: `config/laravellocalization.php`, `config/app.php`
- Middleware: Automatically handles language prefixes in URLs
- Default locale: `ru`
- Fallback locale: `en`

**Translation Files Structure:**
```
lang/
├── ru/
│   ├── common.php          # Common phrases (buttons, forms, statuses)
│   ├── astrology.php       # Astrology-specific terms
│   ├── auth.php           # Authentication messages
│   ├── passwords.php      # Password reset messages
│   └── validation.php     # Validation messages
└── en/
    └── (same structure)
```

**Usage in Blade:**
```blade
{{ __('common.home') }}
{{ __('astrology.daily_horoscope') }}
{{ __('common.save') }}
```

**Usage in Controllers:**
```php
$message = __('common.saved_successfully');
App::setLocale('en'); // Change locale programmatically
```

**URL Structure:**
- `/` or `/ru/about` - Russian (default)
- `/en/about` - English

**Important:**
- NEVER hardcode text in views - always use translation keys
- Sync keys across all language files
- See `docs/LOCALIZATION_GUIDE.md` for comprehensive documentation
