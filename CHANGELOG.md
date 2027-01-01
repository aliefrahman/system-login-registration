# Changelog

## [Unreleased] — 2027-01-01

### Added
- Modul CRUD **Users** untuk role admin (`app/Controllers/UserController.php`, `app/Views/users/*`).
- Modul CRUD **Roles** untuk role admin (`app/Controllers/RoleController.php`, `app/Views/roles/*`, `app/Models/Role.php`).
- Tabel `roles` dan relasi `users.role_id` (FK ke `roles`) pada `database/schema.sql`.
- Router mendukung parameter path `{id}`.
- Navigasi Users/Roles pada layout admin (`app/Views/layouts/main.php`).
- Penyimpanan session di folder khusus `storage/sessions/` (`app/Core/Session.php`).

### Changed
- `User` model: join `roles` untuk menyediakan `role_slug`/`role_name`.
- `AuthController`: redirect dashboard berdasarkan `role_slug`.
- `Session::loginUser`: menyimpan role slug.
- `app/Views/users/*`: menggunakan `role_slug`.
- `.gitignore`: menambahkan `storage/`.

### Fixed
- Error "Anda tidak memiliki akses" saat login admin (redirect memakai `role` lama yang tidak ada).
- Fatal error `relation "roles" does not exist` (migrasi DB + schema baru).
- Undefined index `role` pada `users/index.php`.

## [0.1.0] — Initial
- Sistem login & registrasi multi-role (user/admin) dengan MVC + PostgreSQL.
- CSRF, session secure, verifikasi email.
