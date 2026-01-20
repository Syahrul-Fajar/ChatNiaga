# AGENTS.md

## Build/Lint/Test Commands

- **Run tests**: `php artisan test` or `vendor/bin/phpunit`
- **Run single test**: `php artisan test tests/Unit/ExampleTest.php` or `vendor/bin/phpunit tests/Unit/ExampleTest.php`
- **Run test method**: `vendor/bin/phpunit tests/Unit/ExampleTest.php --filter testMethod`
- **Run Feature tests**: `vendor/bin/phpunit --testsuite Feature`
- **Run Unit tests**: `vendor/bin/phpunit --testsuite Unit`
- **Code linting**: `vendor/bin/pint` (fixes), `vendor/bin/pint --test` (check only)
- **Frontend build**: `npm run build` (production), `npm run dev` (watch mode)

## Architecture & Structure

**Framework**: Laravel 10.10 with Vite for frontend assets  
**API Services**: Stripe, Razorpay, Midtrans, Mollie, CoinGate payment integration  
**Communication**: Twilio, Infobip, ElevenLabs, Google Gemini, Vonage  
**Storage**: AWS S3 integration via AWS SDK  
**Database**: Eloquent ORM with migrations and seeders  
**Cache/Queue**: Redis (Predis), background jobs via Queues  
**Frontend**: Bootstrap 5, Sass, Alpine/Livewire-ready structure  

Key directories:
- `app/Models` - Eloquent models
- `app/Http/Controllers` - Request handlers
- `app/Services` - Business logic
- `app/Jobs` - Queued tasks
- `app/Mail` - Email classes
- `database/migrations` - Schema changes
- `resources/views` - Blade templates
- `routes` - API/web routing
- `tests` - Unit & Feature tests

## Code Style & Conventions

**PHP Standard**: PSR-4 autoloading, PHP 8.1+  
**Linting**: Laravel Pint (enforces PSR-12)  
**Formatting**: 4-space indentation, LF line endings, UTF-8 charset  
**Models**: Use Eloquent conventions; plural table names, camelCase properties  
**Controllers**: Type hint dependencies; single responsibility  
**Database**: Use migrations for schema; seed test data in seeders  
**Error Handling**: Use Laravel exceptions; catch and transform in API responses  
**Imports**: Organize alphabetically; avoid wildcard imports  
**Comments**: Use PHPDoc for public methods/properties  
**Testing**: Arrange-Act-Assert pattern; use factories for test data
