# Changelog

All notable changes to this project will be documented in this file.

## 2.0.3 - 2026-12-29

### What's Changed

- Performance: the package no longer builds Laravel's scheduler on every request. The hourly `newsletter:send-scheduled` run is registered only when the scheduler is used, and its frequency is unchanged.

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-newsletter/compare/2.0.2...2.0.3

## 2.0.2 - 2026-10-28

Tests now load the package migrations with jeffersongoncalves/pest-plugin-database-migrations, in the order declared by the service provider, instead of copying the .php.stub files by hand. No runtime changes.

## 2.0.1 - 2026-08-24

### Fixed

- Public routes (subscribe/confirm/unsubscribe/track/webview) weren't registered under Laravel's `web` middleware group, so session, CSRF, cookies and `$errors` sharing never ran. The new subscribe form (2.0.0) threw `ErrorException: Undefined variable $errors` on every request. Fixes it for anyone who updated to 2.0.0.

## 2.0.0 - 2026-08-24

### Breaking

- Drop Laravel 11 support. Requires `illuminate/*` ^12.0|^13.0 and `orchestra/testbench` ^10.0|^11.0.

### Added

- Filament-free subscribe page at `GET /newsletter/subscribe`: plain Blade + Tailwind (CDN) form, no panel dependency. Toggle with `NEWSLETTER_SUBSCRIBE_FORM_ENABLED`, customize by publishing `--tag=newsletter-views`.
- Restyled confirmed/unsubscribed pages to match, sharing a new `layout.blade.php`.

## v1.0.0 - 2026-07-14

### What's Changed

* fix: pin GitHub Actions to commit SHA by @jeffersongoncalves in https://github.com/jeffersongoncalves/laravel-newsletter/pull/1

### New Contributors

* @jeffersongoncalves made their first contribution in https://github.com/jeffersongoncalves/laravel-newsletter/pull/1

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-newsletter/commits/v1.0.0
