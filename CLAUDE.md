# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

A Laravel 5.7 wedding RSVP and honeymoon gift management application ("Dan and Will"). Guests receive invitation codes, register accounts, RSVP for themselves and plus-ones, and contribute to group honeymoon gifts via Stripe or Monzo bank transfer.

## Commands

```shell
# Install PHP dependencies
composer install

# Run database migrations
php artisan migrate

# Seed database (Voyager admin panel setup)
php artisan db:seed

# Run tests
./vendor/bin/phpunit
# Run a single test file
./vendor/bin/phpunit tests/Feature/ExampleTest.php

# Build frontend assets
npm run dev        # development
npm run production # production (minified)
npm run watch      # watch mode

# Lint (PSR-2)
php phpcs.phar --standard=PSR2 --extensions=php app
```

## Architecture

### Domain model

- **`Invitation`** — one per household; has a unique `code` used to register; `evening` flag distinguishes day vs evening guests
- **`Person`** — each named guest on an invitation; `rsvp` values: `null`/`0` = no response, `1` = attending, `2` = declined; `plus_one` flag marks unnamed guests that need details added
- **`User`** — the account holder who registered via an invitation code; linked to an `Invitation` via `invitation_id`; Voyager role_id `3` = full-day, `4` = evening only
- **`Gift`** — a honeymoon fund item
- **`Pledge`** — a group commitment to a gift; has a `code` for others to join and `split_number` for splitting costs
- **`Message`** — one per person per pledge; holds a payment reference code (`HM#####`), `from`, and `message` fields
- **`Payment`** — a payment against a Message, recorded from Stripe or Monzo webhook

### Controllers

- **`RSVPController`** — handles invitation code entry, account registration, RSVP status updates, dietary details, plus-one management, and music requests. Uses `guest` middleware for registration routes and `auth` for post-login routes.
- **`GiftController`** — gift browsing, pledge creation (all/custom/group types), joining existing pledges, Stripe charge processing, and Monzo webhook handler. The Monzo webhook at `POST /webhook` is unauthenticated.
- **`ManagementController`** — admin UI for creating/editing invitations and people (separate from Voyager).
- **`StatusController`** — dashboard showing RSVP status and bulk invitation code generation.
- **`PageController`** — catch-all route rendering static Blade views from `resources/views/static/`.

### Admin panel

Voyager (`/admin`) is the primary database admin UI. Custom Voyager controllers are in `app/Http/Controllers/Voyager/` and custom Voyager views in `resources/views/vendor/voyager/`.

### Notifications

All email notifications are in `app/Notifications/`. Notifications are sent to `User` or `Person` models depending on whether a person has their own email address.

### Frontend

Blade templates under `resources/views/`, using Bootstrap 4 (vendored SCSS in `resources/assets/scss/`). Laravel Mix compiles `resources/assets/js/app.js` and `resources/assets/scss/app.scss` to `public/`.

### CI/CD

GitLab CI (`.gitlab-ci.yml`) runs composer install, PSR-2 code style check, and PHPUnit. Deploys to staging (`dev.danandwill.com`) on all branches and production (`danandwill.com`) on `master` only, via Laravel Envoy (`Envoy.blade.php`).

### Activity logging

`spatie/laravel-activitylog` is used throughout. Models use `LogsActivity` trait. Log names: `rsvp`, `invitation-database`, `person-database`, `gift-database`, `gifts`, `payment`.
