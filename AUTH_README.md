# Authentication System Documentation

## System Files

### Core Authentication Files
1. **db_config.php** - Database configuration
2. **login.php** - User login with role-based redirect
3. **signup.php** - User registration
4. **logout.php** - Session termination
5. **auth_check.php** - Protected page authentication
6. **database_setup.sql** - Database schema

## Database Setup

### Option 1: Import SQL File
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click on "Import" tab
3. Choose `database_setup.sql`
4. Click "Go" to import

### Option 2: Manual Setup
Your database appears to already exist with the following structure:
- **Database:** system
- **Table:** userinfo
- **Columns:**
  - id (int, auto_increment, primary key)
  - email (varchar, unique)
  - contact (varchar)
  - password (varchar, hashed)
  - role (varchar: 'customer', 'admin', 'staff')

## Configuration

### Database Settings
Edit `db_config.php` if your database credentials differ:
```php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'system');
```

## Features

### Login System (login.php)
- Email and password authentication
- Password verification using password_hash
- Auto-hash plain text passwords on login
- Role-based redirection:
  - Admin/Staff → dashboard.php
  - Customer → home.php
- Form validation and error handling
- Auto-redirect if already logged in

### Registration System (signup.php)
- Email validation and duplicate checking
- Contact number field
- Password strength requirement (min 6 characters)
- Password confirmation matching
- Automatic role assignment as 'customer'
- Secure password hashing with password_hash()
- Redirects to login after successful registration

### Session Management
- **auth_check.php** - Include this at the top of protected pages:
  ```php
  <?php require_once 'auth_check.php'; ?>
  ```
- **logout.php** - Destroys session and redirects to login

## Security Features

✅ **Password Hashing** - Uses PHP's password_hash() with PASSWORD_DEFAULT
✅ **SQL Injection Prevention** - Prepared statements with mysqli
✅ **Session Management** - Secure session handling
✅ **XSS Prevention** - htmlspecialchars() on output
✅ **Input Validation** - Server-side validation for all inputs
✅ **Duplicate Email Prevention** - Checks for existing emails before registration

## Usage Examples

### Protecting a Page
Add this to the top of any page that requires authentication:
```php
<?php require_once 'auth_check.php'; ?>
```

### Accessing User Data in Session
```php
<?php
session_start();
$user_id = $_SESSION['id'];
$user_email = $_SESSION['email'];
$user_role = $_SESSION['role'];
?>
```

### Role-Based Content
```php
<?php if($_SESSION['role'] == 'admin'): ?>
    <!-- Admin only content -->
<?php endif; ?>
```

### Logout Button
```html
<a href="logout.php">Logout</a>
```

## Testing Credentials

### Sample Admin Account
- **Email:** admin@purewaters.com
- **Password:** admin123
- **Role:** admin

### Creating New Users
Users can register through signup.php. New users are automatically assigned the 'customer' role.

## Error Handling

The system includes comprehensive error handling:
- Email validation errors
- Password mismatch errors
- Database connection errors
- Login credential errors
- Duplicate email errors

## User Roles

- **customer** - Regular users (default for new registrations)
- **staff** - Staff members
- **admin** - Administrators

## System Status

✅ **Database configured and connected**  
✅ **Login/Registration fully functional**  
✅ **All dashboard pages protected**  
✅ **Logout implemented across all pages**  
✅ **Role-based access control active**  
✅ **Auto password hashing enabled**

## Troubleshooting

### Cannot connect to database
- Ensure XAMPP MySQL is running
- Verify credentials in `db_config.php`

### Login issues
- Check email/password are correct
- Clear browser cache and cookies
- Verify user exists in database

### Session errors
- Ensure PHP sessions are enabled
- Check no output before session_start()
- Verify auth_check.php is included on protected pages
