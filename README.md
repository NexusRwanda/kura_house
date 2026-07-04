# Kura House — Admin Backend (PHP + MySQL)

Project summary
- This repository contains the static front-end of the Kura House site. This work adds a PHP + MySQL backend that provides an admin dashboard to manage Events, Projects, Team members, and submitted Contact messages.

Goals / tasks to implement
- Add an admin authentication system (login / session management).
- Build an admin dashboard with CRUD pages for Events, Projects, Team, and Contact messages.
- Support file uploads (team pictures, optional project documents, event images) and store safe file metadata in the DB.
- Implement role-based access control (roles & permissions).
- Provide a SQL schema to create the necessary tables and a brief setup guide for PHP + MySQL.

Dashboard structure (pages and sidebar)
- Login: `admin/login.php` — admin authentication page.
- Dashboard Home: `admin/index.php` — overview/stats (counts of events, projects, unread contacts).
- Events Management:
  - `admin/events/list.php` — list events
  - `admin/events/create.php` — create event
  - `admin/events/edit.php` — edit event
  - `admin/events/view.php` — view event details and mapped areas
- Projects Management:
  - `admin/projects/list.php`
  - `admin/projects/create.php` (attach optional document)
  - `admin/projects/edit.php`
  - `admin/projects/view.php`
- Team Management:
  - `admin/team/list.php`
  - `admin/team/create.php` (upload picture)
  - `admin/team/edit.php`
- Contacts / Messages:
  - `admin/contacts/list.php` — view submitted contact forms
  - `admin/contacts/view.php`
-- Admin:
  - `admin/users/edit.php` — update admin credentials
- Settings & Media:
  - `admin/settings.php`
  - `admin/media.php` — uploaded files manager (optional)
- Auth utilities:
  - `admin/logout.php`

Sidebar items (recommended)
- Dashboard
- Events
- Projects
- Team
- Contacts
- Admin
- Media
- Settings
- Logout

Admin operations (full list)
- Authenticate (login / logout), session management.
- Create / Read / Update / Delete events. Each event includes title, date, location, rich description/content, and mapped area(s) for reforestation (simple lat/long or GeoJSON text).
- Create / Update projects, and upload optional attachments (documents). Store metadata and link files to projects.
- Manage team: add roles, name, picture, bio; update or remove team members.
- View and mark Contact Us submissions as read/handled; optionally reply (via email integration).
- Manage admin credentials (single admin user). The system uses a single `users` table for admin credentials; no multi-admin RBAC is required.
- Manage uploaded media files (view/delete) and clear unused uploads.

Database & PHP setup guidance (MySQL + PHP)
- Requirements:
  - PHP 8.0+ (with PDO MySQL extension enabled)
  - MySQL 5.7+ or MariaDB equivalent
  - Web server (Apache / Nginx) with document root pointing to the site

- Quick setup steps:
  1. Create a database and run `database.sql` provided in the repo.
  2. Create a configuration file `config/db.php` with DB credentials and a PDO connection. Example:

```php
<?php
// config/db.php
return new PDO('mysql:host=localhost;dbname=kura_house;charset=utf8mb4','dbuser','dbpass',[
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
```

3. Create `admin` folder and implement the pages listed above. Use `session_start()` and `password_hash()` / `password_verify()` for login.
4. For uploads, create a safe folder outside web root if possible (e.g. `uploads/`), restrict allowed MIME types and file sizes, and store only generated filenames plus original names and mime type in DB.
5. Import initial roles using the `roles` seed in `database.sql`.

Security & best practices
- Use prepared statements (PDO) for all DB queries.
- Use `password_hash()` and `password_verify()` for storing and verifying admin passwords.
- Implement CSRF protection for all state-changing POST forms (token stored in session).
- Validate and sanitize all input (title lengths, allowed HTML if using rich text, etc.).
- Limit upload types (jpg, png, pdf, docx) and enforce max size (e.g. 5–10MB). Scan for dangerous content if possible.
- Restrict admin area by checking `is_logged_in()` and role permissions on every page.

Next steps I can help with
- Scaffold PHP login and dashboard skeleton files.
- Implement Events CRUD and file upload handling.
- Build role & permission checks and example middleware.

Files added
- [database.sql](database.sql) — full schema and seeds (roles)
- [README.md](README.md) — this file


---
