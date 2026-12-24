---
paths:
  - routes/web.php
---

# Routes

## Public landing page routes
- `GET /` (`home`) renders `welcome` (Safaat Marka Group)
- `GET /skk` (`skk`) renders `landing.skk` (PT. Safaat Kirana Kaltim)
- `GET /mba` (`mba`) renders `landing.mba` (PT. Marka Berkah Abadi)

## Shared-hosting utility routes
Shared hosting has no SSH:
- `GET /do-migrations` runs `migrate --force` via `MigrateController` and returns JSON; add `?clear_cache=1` to run `optimize:clear` first.
- `GET /do-backup` runs `db:backup --force` via `BackupDbController` and returns JSON (returns 403 unless `APP_ENV=production`). Point cPanel cron (`wget`/`curl`) here.
- `GET /do-clear-cache` runs `optimize:clear`, `config:cache`, `route:cache`, and `view:cache` via `ClearCacheController` and returns JSON.
