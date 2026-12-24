---
paths:
  - 'app/Console/Commands/**'
---

# Commands

## Production DB backup overwrites one S3 key
`db:backup` dumps MySQL with PDO (`SHOW CREATE` + batched `INSERT`s) and streams the gzip to the `natanetwork` S3 disk (`safaatmarkagroup` bucket) at `database-backups/database.sql.gz` every run. Do NOT use `mysqldump`/Symfony Process: shared hosting disables `proc_open`. `PutObject` is atomic, so the old backup survives a failed upload and is replaced only on success. Production triggers it via the public `GET /do-backup` endpoint (`BackupDbController` calls `db:backup --force`), which cPanel cron hits with `wget`/`curl`.
