(The file `/home/richman/Projects/ticket-system/README.md` exists, but is empty)

# Ticket System

A small Laravel-based ticketing example application for creating and tracking support tickets.

Key points

- Lightweight Laravel app (MVC) with Ticket model and `TicketStatusEnum`.
- Basic web UI under `resources/views/tickets` including an index with status badges and a client-side status dropdown (UI-only).
- Uses Bootstrap for simple table and badge styling.

Requirements

- PHP 8.1+
- Composer
- Node.js + npm (for frontend assets)
- A database supported by Laravel (SQLite, MySQL, Postgres, etc.)

Quick setup

1. Copy `.env.example` to `.env` and set your DB credentials.
2. Install PHP dependencies:

```bash
composer install
```

3. Install JS dependencies and build assets:

```bash
npm install
npm run dev
```

4. Run migrations:

```bash
php artisan migrate
```

5. Start the dev server:

```bash
php artisan serve
```

Where to look

- Tickets UI: `resources/views/tickets/index.blade.php`
- Ticket enum: `app/TicketStatusEnum.php`
- Ticket service: `app/services/TicketService.php`
