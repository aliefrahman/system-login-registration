# Secure Login & Registration System (MVC + PostgreSQL)

A hardened PHP 8+ MVC authentication system with multi-role access control (`user`/`admin`), PostgreSQL (`PDO`), rate limiting, and a modern Bootstrap 5.3.3 + Bootstrap Icons UI.

## Features

- Clean MVC architecture (front controller, router, controllers, models, views, layouts)
- PostgreSQL database connection using `PDO` (`pdo_pgsql`) with prepared statements
- Environment configuration via `.env` (secure production defaults in `.env.example`)
- Modern responsive UI with Bootstrap `5.3.3`, Plus Jakarta Sans, and Bootstrap Icons `1.13.2` (with SRI)
- Split-screen Login & Registration page with smooth tab switcher and password visibility toggle
- Registration with **Repeat Password** (`password_confirmation`) validation on both client and server
- Email verification tokens (`random_bytes`) with **24-hour expiry** (`verification_expires_at`)
- Secure login with `password_hash` / `password_verify` and session ID regeneration
- Role-based access control (`user` / `admin`) — public registration is strictly restricted to `user`
- PostgreSQL-backed rate limiting (`rate_limits`) with automatic expired-row cleanup
- Anti-enumeration generic messages and timing equalization on both login and registration
- Case-insensitive email uniqueness (`strtolower` + `LOWER(email)` unique index)
- CSRF token protection on all `POST` forms & XSS output escaping via `Security::e()`
- HTTP security headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`)

## Technologies

- PHP 8.0+ (with `pdo_pgsql` extension)
- PostgreSQL
- Bootstrap `5.3.3` & Bootstrap Icons `1.13.2`
- HTML5, CSS3, JavaScript
- Nginx / Apache

## Directory Structure

```text
system-login-registration/
├── app/
│   ├── Config/
│   │   └── config.php              # Application, session, and DB configuration
│   ├── Controllers/
│   │   ├── AuthController.php      # Login, register, verify, logout + rate limiting
│   │   └── DashboardController.php # Admin & user dashboards
│   ├── Core/
│   │   ├── Controller.php          # Base controller (views, redirects, auth/CSRF guards)
│   │   ├── Database.php            # Singleton PDO PostgreSQL connection (safe error logging)
│   │   ├── Env.php                 # Lightweight .env loader
│   │   ├── RateLimiter.php         # PostgreSQL rate limiter with expired-row pruning
│   │   ├── Router.php              # GET/POST front-controller router
│   │   ├── Security.php            # CSRF tokens, escaping, lowercase email sanitization
│   │   └── Session.php             # Secure session & flash message helpers
│   ├── Models/
│   │   └── User.php                # User queries with PDO prepared statements & token expiry
│   └── Views/
│       ├── auth/
│       │   └── index.php           # Split-screen Login & Register forms
│       ├── dashboard/
│       │   ├── admin.php           # Admin dashboard view
│       │   └── user.php            # User dashboard view
│       └── layouts/
│           ├── auth.php            # Auth layout (Bootstrap 5.3.3 + Icons 1.13.2 + SRI)
│           └── main.php            # Dashboard layout (Bootstrap 5.3.3 + Icons 1.13.2 + SRI)
├── database/
│   └── schema.sql                  # PostgreSQL schema (users, rate_limits, indexes)
├── public/
│   ├── .htaccess                   # Apache rewrite rules & security headers
│   ├── index.php                   # Front controller & security response headers
│   └── assets/
│       ├── css/
│       │   └── style.css
│       └── js/
│           └── script.js
├── .env.example                    # Secure production environment template
├── .gitignore
└── README.md
```

## Installation

1. Copy the environment file and configure your PostgreSQL credentials:

```bash
cp .env.example .env
```

For **local development** (HTTP without TLS), adjust these values in `.env`:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
SESSION_SECURE=false
```

> In `APP_ENV=local`, email verification links are written to the server's PHP `error_log` (never exposed in HTTP responses).

2. Create the PostgreSQL database and import the schema:

```bash
createdb multi_role_auth
psql -d multi_role_auth -f database/schema.sql
```

> Re-running `psql -d multi_role_auth -f database/schema.sql` safely adds new columns (`verification_expires_at`), tables (`rate_limits`), and indexes (`idx_users_email_lower`) to existing installations.

3. Run locally with PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

4. For Apache/Nginx production deployments, set the document root strictly to the `public/` directory (never the repository root), enable HTTPS, and keep `APP_ENV=production`, `APP_DEBUG=false`, and `SESSION_SECURE=true`.

## Provisioning an Admin Account

Public registration always assigns the `user` role. To promote an existing verified user to `admin`, run directly in PostgreSQL:

```sql
UPDATE users SET role = 'admin', is_verified = TRUE WHERE email = 'admin@example.com';
```

## Routes

| Method | Path | Description |
|--------|------|-------------|
| `GET` | `/` or `/login` | Show login form |
| `POST` | `/login` | Authenticate user (rate limited, CSRF protected) |
| `GET` | `/register` | Show registration form |
| `POST` | `/register` | Register new `user` account (rate limited, CSRF protected) |
| `GET` | `/verify?code=...` | Verify user email (24-hour expiry, rate limited) |
| `POST` | `/logout` | Logout user (CSRF protected) |
| `GET` | `/dashboard` | Redirect to dashboard by role |
| `GET` | `/admin/dashboard` | Admin dashboard (`admin` only) |
| `GET` | `/user/dashboard` | User dashboard (`user` only) |

## Security Controls

- **Privilege Escalation Prevention**: Public registration ignores role input and enforces `role = 'user'`.
- **Rate Limiting**: 15-minute window — `/login` (5 per email+IP, 20 per IP), `/register` (5 per IP), `/verify` (10 failures per IP), with periodic cleanup of expired rows.
- **Anti-Enumeration & Timing Equalization**: Generic error/success messages on login and register, dummy `password_verify()` on unknown emails, and `password_hash()` computed prior to existence checks on registration.
- **Password & Token Security**: `PASSWORD_DEFAULT` hashing, 256-bit `random_bytes` verification tokens with 24-hour TTL cleared upon use.
- **Session Hardening**: `session_regenerate_id(true)` on login, `HttpOnly`, `SameSite=Strict`, and configurable `SESSION_SECURE`.
- **SQLi, XSS & CSRF**: Parameterized PDO prepared statements (`EMULATE_PREPARES => false`), `htmlspecialchars` output escaping, and `hash_equals` CSRF verification.
- **Browser & Header Hardening**: `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `header_remove('X-Powered-By')`, and SRI hashes on Bootstrap CDN assets.
- **Error Handling**: Raw PostgreSQL connection errors are logged via `error_log()` and never leaked to clients.
- **Secrets Isolation**: Credentials live in `.env` (excluded via `.gitignore`).

## License

MIT License

## Author

- Aliefrahman <aliefrahman@gmail.com>
- GitHub: [@aliefrahman](https://github.com/aliefrahman)
- Instagram: [aliefrahman.id](https://www.instagram.com/aliefrahman.id)
