# Installation Guide

## Prerequisites

Before installing the Smart Transport Management System, ensure you have the following installed:

- **PHP** 7.4 or higher
- **MySQL** 5.7 or higher
- **Apache** Web Server
- **phpMyAdmin** (optional, for database management)
- **Composer** (optional, for dependency management)

## Installation Steps

### 1. Clone or Download the Project

```bash
git clone https://github.com/elijahok/smart-eprocurement-system.git
cd smart-eprocurement-system
```

Or download and extract the ZIP file to your web server directory.

### 2. Database Setup

1. **Create Database**
   - Open phpMyAdmin or MySQL command line
   - Create a new database named `transport_system`
   ```sql
   CREATE DATABASE transport_system;
   ```

2. **Import Database Schema**
   - Open phpMyAdmin
   - Select the `transport_system` database
   - Go to the "Import" tab
   - Choose the file `database/schema.sql`
   - Click "Go" to import

   Or via command line:
   ```bash
   mysql -u root -p transport_system < database/schema.sql
   ```

### 3. Configure Database Connection

1. Open `config/database.php`
2. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'transport_system');
   ```

### 4. Configure Application Settings

1. Open `config/config.php`
2. Update `BASE_URL` to match your installation:
   ```php
   define('BASE_URL', 'http://localhost/smart-eprocurement-system');
   ```
   Or if using a domain:
   ```php
   define('BASE_URL', 'https://yourdomain.com');
   ```

### 5. Set File Permissions

Ensure the following directories are writable:
```bash
chmod 755 uploads/
chmod 644 config/database.php
```

### 6. Apache Configuration (Optional)

If you're using Apache, you may need to configure a virtual host or ensure mod_rewrite is enabled:

```apache
<VirtualHost *:80>
    ServerName transport.local
    DocumentRoot /path/to/smart-eprocurement-system
    <Directory /path/to/smart-eprocurement-system>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 7. Access the Application

1. Open your web browser
2. Navigate to: `http://localhost/smart-eprocurement-system`
3. You should see the home page

### 8. Default Login Credentials

After installation, you can login with the default admin account:

- **Username:** admin
- **Password:** admin123

**⚠️ IMPORTANT:** Change the default password immediately after first login!

## Troubleshooting

### Database Connection Error

- Verify database credentials in `config/database.php`
- Ensure MySQL service is running
- Check if database `transport_system` exists

### Permission Denied Errors

- Check file permissions on `uploads/` directory
- Ensure PHP has write permissions

### Page Not Found (404 Errors)

- Verify `BASE_URL` in `config/config.php`
- Check Apache mod_rewrite is enabled
- Verify `.htaccess` file exists

### Session Errors

- Ensure PHP sessions are enabled
- Check `session.save_path` in php.ini
- Verify write permissions on session directory

## Production Deployment

For production deployment:

1. **Security Settings**
   - Set `error_reporting(0)` in `config/config.php`
   - Set `ini_set('display_errors', 0)` in `config/config.php`
   - Enable HTTPS and update `BASE_URL` to use `https://`

2. **Database Security**
   - Use strong database passwords
   - Restrict database user permissions
   - Regular database backups

3. **File Permissions**
   - Set appropriate file permissions (644 for files, 755 for directories)
   - Protect sensitive files with `.htaccess`

4. **Performance**
   - Enable PHP OPcache
   - Use a CDN for static assets
   - Implement caching where appropriate

## Support

For issues or questions, please contact the development team or create an issue on GitHub.

