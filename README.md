# Disabled TagsInput reproduction

A minimal reproduction for Filament v5.12.0 based on the [official template](https://github.com/filamentphp/issue-reproduction-template/tree/5.x).

## Setup

```bash
git clone https://github.com/BenjaminRayner/filament-tags-input-disabled-placeholder.git
cd filament-tags-input-disabled-placeholder
composer setup --no-interaction
php artisan serve --no-interaction
```

Sign in at <http://127.0.0.1:8000/admin> with `test@example.com` / `password`.

Open **Tags Input Reproduction** from the sidebar. The disabled field displays the `Example` badge with an empty text input above it. The expected display is just the badge.
