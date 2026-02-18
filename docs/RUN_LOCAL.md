# Run Local (Windows / XAMPP)

## `php artisan db:show` and `intl` extension

`php artisan db:show` requires the PHP `intl` extension.
If `intl` is disabled, the command can fail.

### Enable `intl` on Windows XAMPP

1. Open `C:\xampp\php\php.ini`
2. Find: `;extension=intl`
3. Remove the leading semicolon so it becomes: `extension=intl`
4. Save the file
5. Restart Apache (and any running PHP CLI/server processes)

## Safe alternatives when `intl` is not enabled

- `php artisan migrate:status`
- `php artisan schema:dump`
- `php artisan tinker` then run:
  - `DB::select('SHOW TABLES');`
- `php artisan db:wipe` (warning: destructive, removes all tables in the configured database)
