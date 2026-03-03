# Medical - Production Hardening

## Implemented
- Session auth + CSRF protection + stricter server-side validation
- Shared layout and shared CSS
- Dedicated app logs in `logs/app.log`
- `.env` support via `includes/env.php`
- `.env.example` template
- Idempotent migration (`migrations/001_hardening.sql`) for safe reruns

## Setup
1. Copy `.env.example` to `.env`
2. Fill real values
3. Start app from `index.php`

## Environment variables
- `APP_ENV` (`production` or `development`)
- `APP_TIMEZONE` (default `Europe/Paris`)
- `APP_SESSION_TIMEOUT` (seconds, default `1800`)
- `APP_ADMIN_USER`
- `APP_ADMIN_PASS_HASH` (recommended) or `APP_ADMIN_PASS`
- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`

## Password hash
Generate once and set `APP_ADMIN_PASS_HASH`:

```powershell
& 'C:\wamp64\bin\php\php8.2.29\php.exe' -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT), PHP_EOL;"
```

## Logs
- PHP error log is redirected to `logs/app.log`
- Keep `logs/.gitignore` so logs are not committed

## Database migration
- Run `migrations/001_hardening.sql`
- Script is idempotent for indexes and foreign keys (checks metadata before creating)
- Still review on staging before production deployment

## Smoke test
1. Open `index.php` and login
2. Create a visit
3. Create a prescription
4. Test search + pagination
5. Logout then verify protected pages redirect to login
