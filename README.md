<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## Installation

```bash
composer install

cp .env.example .env

php artisan key:generate

```

Update your .env file with your application URL (APP_URL), database credentials (DB_*), and mail settings (MAIL_*).


Link storage, run database migrations, and optimize the application:

```bash
php artisan storage:link

php artisan migrate

php artisan optimize

```

## Enable 2FA

1. Install an authenticator app (like Google Authenticator or Authy) on your phone.
2. Open your account **Profile** or **Security** settings and enter your password if asked.
3. Click **Enable** on two-factor authentication to show the QR code.
4. Scan the QR code with your authenticator app.
5. Enter the 6-digit code from your app to confirm and turn on 2FA.
6. Save your recovery codes in a safe place in case you lose your phone.

## Production Server Deployment

1. **Server and Environment Setup**
   - Update Ubuntu packages and security updates.
   - Install and configure Nginx, PHP 8.3+, PHP-FPM and required Laravel 13 extensions.
   - Install and configure MySQL, Composer and Git.
   - Install ZIP/unzip utilities.
   - Create a dedicated MySQL database and user.
   - Configure PHP-FPM with Nginx.

2. **Application Deployment**
   - Download application source code as a ZIP archive from the development server.
   - Upload and extract it into `/var/www/domain`.
   - Configure Git for future code updates and deployments.
   - Export and import the development database.
   - Configure production `.env` settings and application key.
   - Install production dependencies using Composer.
   - Configure file permissions, run migrations and create the storage link.
   - Clear caches and optimize the Laravel application.

3. **Web Server Configuration**
   - Configure Nginx with `/var/www/domain/public` as the document root.
   - Configure PHP-FPM and domain settings.
   - Protect application source code and sensitive files.
   - Verify application accessibility and functionality.

4. **SSL Configuration**
   - Obtain and configure the client-provided SSL certificate and private key.
   - Configure certificate permissions and intermediate certificates.
   - Enable HTTPS and HTTP-to-HTTPS redirection.
   - Verify SSL connectivity.

5. **Firewall and Server Security**
   - Configure UFW to allow only required ports (SSH, HTTP and HTTPS).
   - Restrict public access to MySQL and Redis.
   - Disable root SSH login and enable SSH key authentication.
   - Apply security updates and restrict sensitive file access.

6. **Backup and Disaster Recovery**
   - Schedule automated daily database and application backups.
   - Encrypt and store backups on separate remote storage.
   - Configure daily, weekly and monthly retention.
   - Perform periodic backup restoration tests.