# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

CorSys Ticket Support CRM — a Laravel 10.x web application for managing IT support tickets across multiple clients and projects. The application source lives in `Aplikasi/`.

## Commands

All commands should be run from the `Aplikasi/` directory.

```bash
# Install dependencies
composer install
npm install

# Frontend assets
npm run dev      # Dev server with Vite hot reload
npm run build    # Production build

# Application server
php artisan serve

# Database
php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed   # Reset and reseed

# Tests
php artisan test
./vendor/bin/phpunit --testsuite Feature
./vendor/bin/phpunit --testsuite Unit

# Linting (Laravel Pint)
./vendor/bin/pint             # Fix
./vendor/bin/pint --test      # Check only

# Utilities
php artisan tinker
```

## Architecture

### Authentication & Session

The app uses a **custom session-based auth**, not Laravel's default Auth facade. Middleware: `EnsureTicketAuthenticated` (`app/Http/Middleware/`).

Session keys: `ticket_user_id`, `ticket_user_name`, `ticket_user_level`, `ticket_user_clientid`, `ticket_user_email`, `ticket_user_phone`, `ticket_user_avatar`.

Six roles identified by single-character codes: `A` (Admin), `M` (Manager), `I` (Engineer), `S` (Supervisor), `C` (Client), `P` (Super Client).

### Base Controller Helpers

`app/Http/Controllers/Controller.php` provides shared methods used across all controllers:

- `ticketUser()` — retrieve current user from session
- `generatePrefixedId()` — sequential ID generation (e.g., `T00000001`)
- `applyAudit()` — set `created_by`/`updated_by` timestamps
- `ticketStatuses()` — status enumeration
- `authorizePermission()`, `authorizeAnyRole()` — RBAC checks

### Core Models & Relationships

- **Ticket** (central entity): `belongsTo` Project, Module, Type, and multiple Users (creator, handler, checker, approver); `hasMany` Image, History
- **User**: `belongsToMany` Role; `hasMany` Project (as owner), Ticket
- **Project**: `belongsTo` Client and User (owner); `hasMany` Module, Ticket
- **Client**: `hasMany` User, Project; `hasManyThrough` Ticket

The `Ticket` model maps camelCase accessors to legacy snake_case DB columns (e.g., `ticketid`, `subjek`, `keterangan`). The `User` model supports both bcrypt and legacy MD5 password verification via `verifyPassword()`.

### Ticket Workflow

Status flow: **Open → On Handle → Done IT → Closed** (with a Re-handle state for rejected tickets).

Multi-user assignment: primary handler, secondary checker, backup handler, and approver. All changes are tracked in the `History` model.

### Route Structure

- Public (no auth): `/login`, `/register`, `/webhook/telegram`
- Authenticated CRUD: Tickets, Clients, Projects, Modules, Users, Types, Statuses
- Reports and exports: `/ticket/report`, `/ticket/feedback`, plus Excel/PDF export endpoints
- Telegram management: `/telegram/guide`

### Frontend

Blade templates extend `layouts/app.blade.php`. Vite bundles JS/CSS from `resources/js/app.js` and `resources/css/app.css`.

Frontend libraries in use: **SweetAlert2** (notifications), **Swiper** (image gallery), **modal-video**, **axios**.

### Reporting & Exports

`app/Exports/` contains `TicketReportExport` and `FeedbackReportExport` using `maatwebsite/excel`. PDF generation uses `barryvdh/laravel-dompdf` via dedicated Blade views.

### Telegram Integration

The app integrates with a Telegram bot (`TELEGRAM_BOT_TOKEN`, `TELEGRAM_BOT_USERNAME` in `.env`). The webhook endpoint is `/webhook/telegram`. A Windows batch script `set_telegram_webhook.bat` is provided for local webhook registration.

### Key `.env` Variables

```
APP_URL=http://localhost/ticket.corsys.co.id
DB_DATABASE=corsys_ticket_2
TELEGRAM_BOT_TOKEN=...
TELEGRAM_BOT_USERNAME=CorSysTicketBot
```

### Other Files at Project Root

- `Database/schema.sql` — full DB schema
- `Laporan/` — project documentation (thesis chapters, user manual, PlantUML diagrams)
- `*.py` scripts — data transformation utilities for reports/migrations
- `plantuml.jar` — UML diagram generator for `.puml` files in `Laporan/Diagram/`
