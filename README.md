# Filament RepeatableEntry Bug Reproduction

This repository demonstrates a bug in Filament 3.3.45 where `RepeatableEntry` with array-based data doesn't display values in child Entry components.

## Issue

When using `RepeatableEntry` with array data (not Eloquent models), child Entry components fail to display values. The repeater containers are created correctly, but all field values appear empty.

## Steps to Reproduce

1. Clone this repository
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and generate key: `php artisan key:generate`
4. **Database Setup** (choose one):
   - **SQLite**: Install PHP SQLite extension (`sudo apt-get install php-sqlite3` or similar), then run migrations
   - **MySQL/PostgreSQL**: Update `.env` with your database credentials, then run migrations
5. Run migrations: `php artisan migrate`
6. Create a user: `php artisan make:filament-user` (follow prompts)
7. Start the server: `php artisan serve`
8. Navigate to `/admin/repeater-bug-demo` and login
9. Observe that the "Family Members" repeater shows empty values instead of:
   - Item 1: name = "John Doe", relation = "Father"
   - Item 2: name = "Jane Doe", relation = "Mother"

**Note**: The bug demonstration doesn't require database data - it uses hardcoded array data in the page.

## Expected Behavior

Child Entry components should display values from the array items.

## Actual Behavior

Child Entry components display empty values.

## Environment

- Laravel: 12.44.0
- Filament: 3.3.45
- PHP: 8.2+
- Database: SQLite (default)

## Code Location

The bug demonstration is in:
- `app/Filament/Pages/RepeaterBugDemo.php` - Page with RepeatableEntry using array data

## Related Issue

See the full issue report in the Filament repository for detailed explanation and proposed fixes.
