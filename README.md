# Filament RepeatableEntry Bug Reproduction

This repository demonstrates a bug in Filament 3.3.45 where `RepeatableEntry` with array-based data doesn't display values in child Entry components.

## Issue

When using `RepeatableEntry` with array data (not Eloquent models), child Entry components fail to display values. The repeater containers are created correctly, but all field values appear empty.

## Steps to Reproduce

1. Clone this repository
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and generate key: `php artisan key:generate`
4. Ensure SQLite is enabled in PHP (or use MySQL/PostgreSQL by updating `.env`)
5. Create a user: `php artisan make:filament-user` (follow prompts)
6. Start the server: `php artisan serve`
7. Navigate to `/admin/repeater-bug-demo` and login
8. Observe that the "Family Members" repeater shows empty values instead of:
   - Item 1: name = "John Doe", relation = "Father"
   - Item 2: name = "Jane Doe", relation = "Mother"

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
