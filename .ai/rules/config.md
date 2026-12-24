---
paths:
  - config/database.php
---

# Config

## MySQL, not SQLite
App DB is MySQL `safaatmarkagroup` (`.env`), test DB `safaatmarkagroup_test` (`phpunit.xml`). `SESSION_DRIVER` and `CACHE_STORE` are `file`, and `QUEUE_CONNECTION` is `sync` for shared-hosting compatibility.
