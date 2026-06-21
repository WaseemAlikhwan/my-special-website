# Portfolio Website — Waseem Al-Ikhwan

Bilingual (Arabic / English) Laravel portfolio with an admin dashboard for projects, site settings, and contact messages.

## Stack

- Laravel 13, PHP 8.4+
- SQLite
- Tailwind CSS v4 + Vite

## Features

- Public portfolio with project gallery lightbox and live preview links
- Contact form with inbox in admin
- Editable site content (hero, nav, portfolio labels, social links)
- Admin CRUD for projects (cover image, gallery, live URL)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Admin panel: `/admin`  
Default credentials (change in `.env`):

```
ADMIN_EMAIL=waseem@example.com
ADMIN_PASSWORD=password
```

## Environment

| Variable | Description |
|----------|-------------|
| `PORTFOLIO_EMAIL` | Email shown on the contact section |
| `ADMIN_EMAIL` | Admin login email |
| `ADMIN_PASSWORD` | Admin login password |

Never commit `.env` — it is listed in `.gitignore`.

## License

MIT
