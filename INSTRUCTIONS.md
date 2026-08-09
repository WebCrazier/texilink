# Texilink — Setup, Login & Usage Guide

Laravel + Vuexy admin app for taxi / association style user management (admin, driver, rank_marshal roles).

---

## Requirements

- XAMPP (PHP 8.1+, Apache, MySQL)
- Composer
- Node.js (optional)

---

## Quick Start

### 1. Path

```text
D:\xampp\htdocs\Texilink
```

### 2. Start XAMPP

Start **Apache** and **MySQL**.

### 3. Database

Create database:

```text
texilink
```

```bash
cd D:\xampp\htdocs\Texilink
composer install
copy .env.example .env
php artisan key:generate
```

`.env`:

```env
APP_NAME=Texilink
APP_URL=http://localhost/Texilink
DB_DATABASE=texilink
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. Open

- Home: `http://localhost/Texilink/`
- Login: `http://localhost/Texilink/login`
- Register: `http://localhost/Texilink/register`
- Dashboard: `http://localhost/Texilink/home`
- Also: `http://localhost/Texilink/public/login`

---

## Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@texilink.local` | `Admin@Texilink2026!` |
| User (driver) | `user@texilink.local` | `User@Texilink2026!` |

---

## How to Use

### Admin
Manage users, associations, and system modules from the dashboard.

### Driver / User
Access role-based home screens after login.

---

## Troubleshooting

Root `.htaccess` uses `RewriteBase /Texilink`.

```bash
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## Security

- Do not commit `.env` or `PROJECT_CREDENTIALS.txt`
- Rotate demo passwords for any shared deploy
- Set `APP_DEBUG=false` for production
