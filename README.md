# Secure Login & Registration System (MVC + PostgreSQL)

A secure PHP 8+ MVC authentication system with multi-role access control (`user`/`admin`), CSRF protection, and PostgreSQL (`PDO`).

## Features

- Clean MVC architecture (front controller, router, controllers, models, views, layouts)
- PostgreSQL database connection using `PDO` (`pdo_pgsql`) with prepared statements
- Environment configuration via `.env`
- User registration with email verification token (`random_bytes`)
- Secure login system with `password_hash` / `password_verify` and session ID regeneration
- Role-based access control (`user` / `admin`)
- CSRF token protection on all `POST` forms
- XSS protection via output escaping helper
- Responsive UI with Bootstrap 5

## Technologies

- PHP 8.0+ (with `pdo_pgsql` extension)
- PostgreSQL
- Bootstrap 5
- HTML5, CSS3, JavaScript
- Nginx / Apache

## Directory Structure

```text
system-login-registration/
├── app/
│   ├── Config/
│   │   └── config.php              # Application, session, and DB configuration
│   ├── Controllers/
│   │   ├── AuthController.php      # Login, register, verify, logout handlers
│   │   └── DashboardController.php # Admin & user dashboards
│   ├── Core/
│   │   ├── Controller.php          # Base controller (views, redirects, auth/CSRF guards)
│   │   ├── Database.php            # Singleton PDO PostgreSQL connection
│   │   ├── Env.php                 # Lightweight .env loader
│   │   ├── Router.php              # GET/POST front-controller router
│   │   ├── Security.php            # CSRF tokens, escaping, sanitization
│   │   └── Session.php             # Secure session & flash message helpers
│   ├── Models/
│   │   └── User.php                # User queries with PDO prepared statements
│   └── Views/
│       ├── auth/
│       │   └── index.php           # Login & Register forms
│       ├── dashboard/
│       │   ├── admin.php           # Admin dashboard view
│       │   └── user.php            # User dashboard view
│       └── layouts/
│           ├── auth.php            # Auth layout
│           └── main.php            # Dashboard layout
├── database/
│   └── schema.sql                  # PostgreSQL schema
├── public/
│   ├── .htaccess                   # Apache rewrite rules
│   ├── index.php                   # Front controller
│   └── assets/
│       ├── css/
│       │   └── style.css
│       └── js/
│           └── script.js
├── .env.example
├── .gitignore
└── README.md
```

## Installation

1. Copy environment file and update your PostgreSQL credentials:

```bash
cp .env.example .env
```

2. Create the PostgreSQL database and import the schema:

```bash
createdb multi_role_auth
psql -d multi_role_auth -f database/schema.sql
```

3. Run locally with PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

4. For Apache/Nginx, set the document root to the `public/` directory.

## Routes

| Method | Path | Description |
|--------|------|-------------|
| `GET` | `/` or `/login` | Show login form |
| `POST` | `/login` | Authenticate user |
| `GET` | `/register` | Show registration form |
| `POST` | `/register` | Register new user |
| `GET` | `/verify?code=...` | Verify user email |
| `POST` | `/logout` | Logout user (CSRF protected) |
| `GET` | `/dashboard` | Redirect to dashboard by role |
| `GET` | `/admin/dashboard` | Admin dashboard (`admin` only) |
| `GET` | `/user/dashboard` | User dashboard (`user` only) |

## Security Features

- Password hashing using `PASSWORD_DEFAULT`
- CSRF token validation with `hash_equals`
- `session_regenerate_id(true)` on login
- `HttpOnly` & `SameSite=Strict` session cookies
- Parameterized PDO prepared statements (PostgreSQL)
- Cryptographically secure verification tokens (`random_bytes`)
- Output escaping via `htmlspecialchars`
- Credentials isolated in `.env` (gitignored)

## License

MIT License

## Author

- Aliefrahman <aliefrahman@gmail.com>
- GitHub: [@aliefrahman](https://github.com/aliefrahman)
- Instagram: [aliefrahman.id](https://www.instagram.com/aliefrahman.id)
