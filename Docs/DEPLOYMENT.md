# Deployment Guide - Appointment Booking System

Complete guide for deploying the Appointment Booking System to production.

---

## 📋 Table of Contents

1. [Deployment Options](#deployment-options)
2. [Prerequisites](#prerequisites)
3. [Option 1: Shared Hosting (cPanel)](#option-1-shared-hosting-cpanel)
4. [Option 2: VPS (Ubuntu + LAMP)](#option-2-vps-ubuntu--lamp)
5. [Option 3: XAMPP Local Server](#option-3-xampp-local-server)
6. [SSL Certificate Setup](#ssl-certificate-setup)
7. [Database Backup & Restore](#database-backup--restore)
8. [Security Hardening](#security-hardening)
9. [Performance Optimization](#performance-optimization)
10. [Monitoring & Logs](#monitoring--logs)
11. [Troubleshooting](#troubleshooting)
12. [Deployment Checklist](#deployment-checklist)

---

## Deployment Options

| Option                      | Best For                          | Difficulty | Cost          |
| --------------------------- | --------------------------------- | ---------- | ------------- |
| **Shared Hosting (cPanel)** | Small businesses, low traffic     | Easy       | $5-15/month   |
| **VPS (Ubuntu + LAMP)**     | Medium businesses, medium traffic | Medium     | $10-50/month  |
| **XAMPP Local Server**      | Development, testing              | Easy       | Free          |
| **Cloud Platform**          | Large businesses, high traffic    | Advanced   | $20-200/month |

---

## Prerequisites

### System Requirements

| Component   | Minimum | Recommended |
| ----------- | ------- | ----------- |
| **PHP**     | 7.4     | 8.2+        |
| **MySQL**   | 5.7     | 8.0+        |
| **Apache**  | 2.4     | 2.4+        |
| **RAM**     | 512 MB  | 2 GB        |
| **Storage** | 100 MB  | 1 GB        |

### Required PHP Extensions

- PDO
- MySQLi
- JSON
- Session
- OpenSSL
- mbstring

---

## Option 1: Shared Hosting (cPanel)

### Step 1: Prepare Files

```bash
# Create zip of your project
zip -r appointment-system.zip lnt-internship-projects-2026/
Step 2: Upload Files
Login to cPanel

Open File Manager

Navigate to public_html

Upload appointment-system.zip

Extract files

Step 3: Create Database
In cPanel, open MySQL Databases

Create database: yourusername_lnt_framework

Create database user: yourusername_appuser

Set strong password

Add user to database with ALL PRIVILEGES

Step 4: Import Database
Open phpMyAdmin

Select your database

Click Import tab

Choose SQL file and import

Step 5: Configure Connection
Edit index.php:

php
$pdo = new PDO(
    'mysql:host=localhost;dbname=yourusername_lnt_framework',
    'yourusername_appuser',
    'your_password'
);
Step 6: Set Permissions (cPanel File Manager)
Set index.php to 644

Set modules/ folder to 755

Set core/ folder to 755

Step 7: Test
Visit: http://yourdomain.com/lnt-internship-projects-2026/

Option 2: VPS (Ubuntu + LAMP)
Step 1: Update System
bash
sudo apt update && sudo apt upgrade -y
Step 2: Install LAMP Stack
bash
# Install Apache
sudo apt install apache2 -y

# Install MySQL
sudo apt install mysql-server -y

# Install PHP and extensions
sudo apt install php php-mysql php-mbstring php-json php-curl php-xml -y

# Enable Apache modules
sudo a2enmod rewrite
sudo systemctl restart apache2
Step 3: Configure MySQL
bash
# Secure MySQL installation
sudo mysql_secure_installation
# Follow prompts:
# - Set root password
# - Remove anonymous users: Yes
# - Disallow root login remotely: Yes
# - Remove test database: Yes
# - Reload privilege tables: Yes

# Login to MySQL
sudo mysql -u root -p
sql
CREATE DATABASE lnt_framework;
CREATE USER 'app_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON lnt_framework.* TO 'app_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
Step 4: Import Database
bash
# Upload SQL file to server first, then import
mysql -u app_user -p lnt_framework < /path/to/database_schema.sql
Step 5: Upload Files
bash
# Create web directory
sudo mkdir -p /var/www/html/lnt-internship-projects-2026

# Copy files (use SCP or FTP)
sudo cp -r /path/to/your/project/* /var/www/html/lnt-internship-projects-2026/
Step 6: Configure Virtual Host
bash
sudo nano /etc/apache2/sites-available/appointment-system.conf
Add this configuration:

apache
<VirtualHost *:80>
    ServerName appointments.yourdomain.com
    DocumentRoot /var/www/html/lnt-internship-projects-2026

    <Directory /var/www/html/lnt-internship-projects-2026>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
Step 7: Enable Site
bash
sudo a2ensite appointment-system.conf
sudo a2dissite 000-default.conf
sudo systemctl restart apache2
Step 8: Set Permissions
bash
sudo chown -R www-data:www-data /var/www/html/lnt-internship-projects-2026
sudo chmod -R 755 /var/www/html/lnt-internship-projects-2026
Step 9: Configure Firewall
bash
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
Step 10: Update Database Connection
Edit /var/www/html/lnt-internship-projects-2026/index.php:

php
$pdo = new PDO(
    'mysql:host=localhost;dbname=lnt_framework',
    'app_user',
    'strong_password_here'
);
Step 11: Test
bash
# Restart Apache
sudo systemctl restart apache2

# Visit
http://your-server-ip/lnt-internship-projects-2026/
Option 3: XAMPP Local Server
Step 1: Install XAMPP
Download from: https://www.apachefriends.org/

Install to C:\xampp (Windows) or /Applications/XAMPP (Mac)

Open XAMPP Control Panel

Start Apache and MySQL

Step 2: Configure MySQL Port (if needed)
If port 3306 is in use, change to 3307:

Edit C:\xampp\mysql\bin\my.ini:

ini
[client]
port=3307

[mysqld]
port=3307
Update phpMyAdmin:
Edit C:\xampp\phpMyAdmin\config.inc.php:

php
$cfg['Servers'][$i]['port'] = '3307';
Step 3: Copy Project Files
bash
# Windows
xcopy C:\path\to\project C:\xampp\htdocs\lnt-internship-projects-2026 /E /I

# Mac/Linux
cp -r /path/to/project /Applications/XAMPP/htdocs/lnt-internship-projects-2026
Step 4: Create Database
Open: http://localhost/phpmyadmin

Click New

Database name: lnt_framework

Click Create

Step 5: Import SQL
Run this SQL:

sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    display_name VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME NOT NULL
);

CREATE TABLE lnt_appointment_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slot_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    capacity INT DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    created_by_user_id INT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
);

CREATE TABLE lnt_appointment_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slot_id INT NOT NULL,
    user_id INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    note TEXT NULL,
    approved_by_user_id INT NULL,
    approved_at DATETIME NULL,
    completed_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    FOREIGN KEY (slot_id) REFERENCES lnt_appointment_slots(id) ON DELETE CASCADE
);

INSERT INTO users (username, password_hash, email, display_name, is_active, created_at)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com', 'Administrator', 1, NOW());

INSERT INTO lnt_appointment_slots (slot_date, start_time, end_time, capacity, is_active, created_by_user_id, created_at, updated_at)
VALUES (DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', '11:00:00', 2, 1, 1, NOW(), NOW());
Step 6: Configure Database Connection
Edit index.php:

php
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=lnt_framework', 'root', '');
Step 7: Test
text
http://localhost/lnt-internship-projects-2026/
SSL Certificate Setup
For VPS with Let's Encrypt
bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Get certificate
sudo certbot --apache -d appointments.yourdomain.com

# Test auto-renewal
sudo certbot renew --dry-run
For Shared Hosting
Purchase SSL certificate from your hosting provider

Install via cPanel (usually one-click install)

Force HTTPS in .htaccess:

apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]
Force HTTPS in PHP
Add to index.php:

php
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}
Database Backup & Restore
Automated Backup Script
Create /backup.sh:

bash
#!/bin/bash
# Database backup script

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups"
DB_NAME="lnt_framework"
DB_USER="app_user"
DB_PASS="your_password"

# Create backup directory if not exists
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_$DATE.sql

# Compress
gzip $BACKUP_DIR/db_$DATE.sql

# Keep only last 30 days
find $BACKUP_DIR -type f -name "*.gz" -mtime +30 -delete

echo "Backup completed: db_$DATE.sql.gz"
Make it executable:

bash
chmod +x /backup.sh
Schedule Backup (Cron)
bash
# Edit crontab
crontab -e

# Add daily backup at 2 AM
0 2 * * * /bin/bash /backup.sh
Restore Database
bash
# Uncompress backup
gunzip /backups/db_20260326_020000.sql.gz

# Restore
mysql -u app_user -p lnt_framework < /backups/db_20260326_020000.sql
Security Hardening
1. Change Default Admin Password
sql
UPDATE users SET password_hash = '$2y$10$NEW_HASH_HERE' WHERE username = 'admin';
Generate new hash using:

php
echo password_hash('your_new_password', PASSWORD_DEFAULT);
2. Protect Sensitive Files
Create .htaccess in project root:

apache
# Prevent directory listing
Options -Indexes

# Protect sensitive files
<FilesMatch "^(config\.php|\.htaccess|\.env)">
    Order allow,deny
    Deny from all
</FilesMatch>

# Protect database credentials
<Files "index.php">
    Order allow,deny
    Allow from all
</Files>
3. Disable Error Display
In php.ini:

ini
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
4. Secure MySQL
sql
# Remove anonymous users
DELETE FROM mysql.user WHERE User='';

# Remove test database
DROP DATABASE IF EXISTS test;
DELETE FROM mysql.db WHERE Db='test';

# Apply changes
FLUSH PRIVILEGES;
5. Set Strong MySQL Password
sql
ALTER USER 'app_user'@'localhost' IDENTIFIED BY 'Strong_P@ssw0rd_123!';
Performance Optimization
PHP Configuration
Edit php.ini:

ini
memory_limit = 256M
max_execution_time = 60
upload_max_filesize = 10M
post_max_size = 10M
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 4000
Apache Optimization
Edit /etc/apache2/apache2.conf:

apache
KeepAlive On
MaxKeepAliveRequests 100
KeepAliveTimeout 5
<IfModule mpm_prefork_module>
    StartServers 5
    MinSpareServers 5
    MaxSpareServers 10
    MaxRequestWorkers 150
    MaxConnectionsPerChild 10000
</IfModule>
MySQL Optimization
Edit /etc/mysql/my.cnf:

ini
[mysqld]
innodb_buffer_pool_size = 256M
query_cache_type = 1
query_cache_size = 32M
max_connections = 100
tmp_table_size = 64M
max_heap_table_size = 64M
Enable Caching
Add to index.php:

php
// Set cache headers for static assets
if (preg_match('/\.(css|js|jpg|png|gif)$/', $_SERVER['REQUEST_URI'])) {
    header('Cache-Control: public, max-age=86400');
    header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 86400) . ' GMT');
}
Monitoring & Logs
Apache Logs
bash
# Access logs
tail -f /var/log/apache2/access.log

# Error logs
tail -f /var/log/apache2/error.log
MySQL Logs
bash
# Enable general log
sudo nano /etc/mysql/my.cnf
# Add:
general_log = 1
general_log_file = /var/log/mysql/mysql.log

# View logs
tail -f /var/log/mysql/mysql.log
Application Logs
Add to index.php:

php
// Log errors
function log_error($message) {
    $log_file = __DIR__ . '/logs/error.log';
    $date = date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$date] $message\n", FILE_APPEND);
}
Server Monitoring
bash
# Memory usage
free -h

# Disk space
df -h

# CPU load
top
htop

# Network connections
netstat -tulpn
```
