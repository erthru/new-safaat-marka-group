---
paths:
  - 'resources/views/**'
---

# Views

## All frontend assets are local, no CDN and no Vite
Frontend assets are hosted locally in `public/`: `css/bootstrap.min.css` (compiled from `resources/scss/theme.scss` via `php artisan theme:css`), `js/jquery.min.js`, and `js/bootstrap.bundle.min.js`. Reference them with `asset()` in Blade views. Do not introduce `@vite`, Tailwind, npm, or CDN links — kept this way for shared-hosting compatibility.

## Three merged landing pages with isolated assets
This project serves three public landing pages, each with its own isolated CSS and image folder to avoid style or filename collisions:
- `/` (`resources/views/welcome.blade.php`): Safaat Marka Group — `public/css/landing-group.css`, `public/js/landing-group.js`, `public/images/group/`
- `/skk` (`resources/views/landing/skk.blade.php`): PT. Safaat Kirana Kaltim — `public/css/landing-skk.css`, `public/js/landing-skk.js`, `public/images/skk/`
- `/mba` (`resources/views/landing/mba.blade.php`): PT. Marka Berkah Abadi — `public/css/landing-mba.css`, `public/images/mba/`
