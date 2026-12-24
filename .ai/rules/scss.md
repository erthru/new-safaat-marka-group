---
paths:
  - 'resources/scss/**'
---

# Scss

## Compile Bootstrap theme with scssphp
Frontend has no npm, Vite, or Tailwind. Bootstrap 5 is compiled from Sass via `scssphp`: edit `resources/scss/theme.scss` (e.g. `$primary`) then run `php artisan theme:css` or `composer css` to regenerate `public/css/bootstrap.min.css` (committed). Never add Tailwind classes, `@vite`, or npm steps.
