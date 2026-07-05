# Kura House - Complete PHP/MySQL Web Application

A full-featured PHP/MySQL web application for Kura House with a comprehensive admin dashboard for managing events, projects, team members, contacts, and website settings.

## Features

### Admin Dashboard
- **Authentication System**: Secure login/logout with password hashing
- **Dashboard**: Overview with statistics cards
- **Events Management**: Full CRUD with draft/publish workflow
- **Projects Management**: Full CRUD with draft/publish workflow
- **Team Management**: Add, edit, and manage team members with social links
- **Contacts Module**: View, search, and filter contact form submissions
- **Admin Users**: Create, edit, disable admins, and change passwords
- **Media Library**: Upload, preview, and manage images
- **Settings**: Configure website settings and social media links

### Security Features
- Prepared statements (PDO) for SQL injection prevention
- CSRF token protection on all forms
- Password hashing using `password_hash()` and `password_verify()`
- Session management with regeneration
- Input sanitization and validation
- Secure file upload with type and size validation
- Role-based authorization (admin/super_admin)

## Requirements

- PHP 8.0 or higher
- MySQL 5.7+ or MariaDB equivalent
- Apache or Nginx web server
- PDO MySQL extension enabled
- Fileinfo extension enabled

## Installation

### 1. Database Setup

Import the provided `database.sql` file into your MySQL database:

```bash
mysql -u root -p kura_house < database.sql
```

Or use phpMyAdmin to import the file.

### 2. Configuration

Edit `config/database.php` to match your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'kura_house');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Edit `config/constants.php` to set your site URL:

```php
define('SITE_URL', 'http://localhost/kura_house-main');
```

### 3. Create Admin User

Run the seeding script to create the initial admin user:

```bash
php seed_admin.php
```

**Default Credentials:**
- Email: `admin@kurahouse.org`
- Password: `Admin@123`

⚠️ **IMPORTANT**: Change the password immediately after first login and delete the `seed_admin.php` file for security.

### 4. Set Permissions

Ensure the `uploads` directory is writable:

```bash
chmod 755 uploads
```

On Windows, this is usually not required.

## Folder Structure

```
kura_house-main/
├── admin/                 # Admin panel
│   ├── events/            # Events management
│   ├── projects/          # Projects management
│   ├── team/              # Team management
│   ├── contacts/          # Contact messages
│   ├── users/             # Admin users
│   ├── media/             # Media library
│   ├── index.php          # Dashboard
│   ├── settings.php       # Settings
│   └── logout.php         # Logout
├── auth/                  # Authentication
│   ├── login.php          # Login page
│   └── logout.php         # Logout handler
├── config/                # Configuration files
│   ├── database.php       # Database connection
│   └── constants.php      # Application constants
├── includes/              # Shared functions
│   └── functions.php      # Helper functions
├── uploads/               # Uploaded files
├── css/                   # Stylesheets
├── js/                    # JavaScript files
├── lib/                   # Third-party libraries
├── database.sql           # Database schema
├── database_changes.md    # Database modification documentation
├── seed_admin.php         # Admin user seeding script
└── README.md             # This file
```

## Admin Panel Access

Access the admin panel at:
```
http://localhost/kura_house-main/auth/login.php
```

## Default Admin Credentials

- **Email**: admin@kurahouse.org
- **Password**: Admin@123

⚠️ **Security Warning**: Change these credentials immediately after first login!

## Module Details

### Events Module
- **Fields**: Title, slug, description, date, time, location, image, status
- **Features**: Create, edit, view, publish/unpublish, search, pagination
- **Status**: Draft or Published

### Projects Module
- **Fields**: Title, slug, description, category, image, status
- **Features**: Create, edit, view, publish/unpublish, search, pagination
- **Status**: Draft or Published

### Team Module
- **Fields**: Name, position, bio, image, email, social links
- **Features**: Create, edit, view, search
- **Social**: Facebook, Instagram, LinkedIn

### Contacts Module
- **Fields**: Name, email, phone, subject, message
- **Features**: View, search, filter by read/unread status
- **No Delete**: Messages are preserved for records

### Admin Users Module
- **Fields**: Name, email, role, status
- **Features**: Create, edit, change password, enable/disable
- **Roles**: Admin, Super Admin

### Media Module
- **Features**: Upload images, preview, delete
- **Validation**: File type (JPG, PNG, GIF, WebP), max size 5MB
- **Storage**: Unique filenames generated automatically

### Settings Module
- **Fields**: Site name, logo, email, phone, address, about
- **Social**: Facebook, Instagram, LinkedIn, YouTube

## Security Implementation

### CSRF Protection
All forms include CSRF tokens generated via `generateCsrfToken()` and verified via `verifyCsrfToken()`.

### Password Security
- Passwords hashed using `password_hash()` with PASSWORD_DEFAULT
- Verification using `password_verify()`
- Minimum password length: 8 characters

### SQL Injection Prevention
- All database queries use prepared statements (PDO)
- Parameter binding for all user input

### XSS Prevention
- Output escaping using `htmlspecialchars()`
- Input sanitization via `sanitize()` function

### File Upload Security
- MIME type validation
- File extension validation
- File size limits (5MB)
- Unique filename generation
- Storage outside web root recommended

## Database Modifications

See `database_changes.md` for detailed documentation of all database schema modifications made to the original schema.

## Troubleshooting

### Database Connection Error
- Check `config/database.php` credentials
- Ensure MySQL server is running
- Verify database exists

### File Upload Issues
- Check `uploads` directory permissions
- Verify PHP upload limits in php.ini
- Ensure fileinfo extension is enabled

### Session Issues
- Check PHP session configuration
- Verify session save path is writable
- Clear browser cookies

## Development Notes

### Adding New Modules
1. Create folder in `admin/`
2. Create list, create, edit, view pages
3. Add sidebar link in all admin pages
4. Implement CRUD operations with prepared statements
5. Add CSRF protection to all forms

### Modifying Database
1. Update `database.sql`
2. Document changes in `database_changes.md`
3. Provide migration SQL for existing installations

## License

This project is proprietary software for Kura House.

## Support

For issues or questions, please contact the development team.

---

**Version**: 1.0.0  
**Last Updated**: July 2026
