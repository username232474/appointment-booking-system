# Installation Guide - Appointment Booking System

This guide will walk you through installing and configuring the Appointment Booking System.

---

## 📋 Prerequisites

### Software Requirements

| Software    | Version | Purpose                 |
| ----------- | ------- | ----------------------- |
| XAMPP       | 3.3.0+  | Web server and database |
| Web Browser | Latest  | Access the application  |
| Text Editor | Any     | View/Edit files         |

### System Requirements

| Component | Minimum | Recommended |
| --------- | ------- | ----------- |
| RAM       | 512 MB  | 2 GB        |
| Storage   | 100 MB  | 500 MB      |
| CPU       | 1 GHz   | 2 GHz       |

---

## Step 1: Install XAMPP

### Download XAMPP

1. Go to: https://www.apachefriends.org/download.html
2. Download XAMPP for your operating system
3. Choose version with PHP 8.2+

### Install XAMPP

**Windows:**

1. Run the installer
2. Select components: Apache, MySQL, PHP, phpMyAdmin
3. Install to `C:\xampp\` (default)
4. Complete installation

**Mac:**

1. Mount the DMG file
2. Drag XAMPP to Applications folder
3. Run XAMPP from Applications

### Start XAMPP

1. Open XAMPP Control Panel
2. Click **Start** for **Apache**
3. Click **Start** for **MySQL**
4. Both should turn **GREEN**

---

## Step 2: Configure MySQL Port (if needed)

### Check if Port 3306 is in Use

Open Command Prompt:

```cmd
netstat -ano | findstr :3306
If Port 3306 is in Use
Option A: Kill the process

cmd
taskkill /F /PID [PID_NUMBER]
Option B: Change XAMPP MySQL to port 3307

Open C:\xampp\mysql\bin\my.ini

Change both port=3306 to port=3307

Save and restart MySQL

Option C: Update phpMyAdmin for port 3307

Open C:\xampp\phpMyAdmin\config.inc.php
Add: $cfg['Servers'][$i]['port'] = '3307';

Step 3: Copy Project Files
Create Project Folder
cmd
cd C:\xampp\htdocs
mkdir lnt-internship-projects-2026
Copy Files
Copy all project files to:

text
C:\xampp\htdocs\lnt-internship-projects-2026\
Verify Structure
text
lnt-internship-projects-2026/
├── index.php
├── core/
├── modules/
│   └── appointments/
│       ├── module.json
│       ├── migrations/
│       ├── routes/
│       ├── views/
│       └── assets/
└── docs/
Step 4: Create Database
Method A: Using phpMyAdmin
Open: http://localhost/phpmyadmin

Click New in left sidebar

Database name: lnt_framework

Collation: utf8mb4_unicode_ci

Click Create

Method B: Using MySQL Command Line
cmd
cd C:\xampp\mysql\bin
mysql -u root -P 3307
sql
CREATE DATABASE lnt_framework;
USE lnt_framework;
Step 5: Run SQL Script
Create Tables
Copy and run this SQL in phpMyAdmin:

sql
USE lnt_framework;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    display_name VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME NOT NULL
);

-- Appointment slots table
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

-- Bookings table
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

-- Insert admin user (password: password)
INSERT INTO users (username, password_hash, email, display_name, is_active, created_at)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com', 'Administrator', 1, NOW());

-- Insert test slot (tomorrow)
INSERT INTO lnt_appointment_slots (slot_date, start_time, end_time, capacity, is_active, created_by_user_id, created_at, updated_at)
VALUES (DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', '11:00:00', 2, 1, 1, NOW(), NOW());
Verify Installation
sql
SHOW TABLES;
SELECT * FROM users;
SELECT * FROM lnt_appointment_slots;
Step 6: Configure Database Connection
Update index.php
Open C:\xampp\htdocs\lnt-internship-projects-2026\index.php

Find this line:

php
$pdo = new PDO('mysql:host=localhost;port=3306;dbname=lnt_framework', 'root', '');
If using port 3306:

php
$pdo = new PDO('mysql:host=localhost;port=3306;dbname=lnt_framework', 'root', '');
If using port 3307:

php
$pdo = new PDO('mysql:host=localhost;port=3307;dbname=lnt_framework', 'root', '');
Step 7: Set File Permissions
Windows
No additional permissions needed if using XAMPP.

Mac/Linux
bash
chmod -R 755 /Applications/XAMPP/htdocs/lnt-internship-projects-2026
chmod 644 /Applications/XAMPP/htdocs/lnt-internship-projects-2026/index.php
Step 8: Test Installation
Test Database Connection
Create test file: C:\xampp\htdocs\lnt-internship-projects-2026\test.php

php
<?php
try {
    $pdo = new PDO('mysql:host=localhost;port=3307;dbname=lnt_framework', 'root', '');
    echo "<h1 style='color:green'>✓ Database connection successful!</h1>";
} catch (PDOException $e) {
    echo "<h1 style='color:red'>✗ Database connection failed: " . $e->getMessage() . "</h1>";
}
?>
Visit: http://localhost/lnt-internship-projects-2026/test.php

Test Application
Visit: http://localhost/lnt-internship-projects-2026/

You should see the Appointment Booking System home page.

Step 9: Login and Test
Login as Admin
Click Login

Username: admin

Password: password

Click Login

Test Features
Create a slot: Manage Slots → Create Slot

Book appointment: Book Appointment → Select slot → Confirm

View appointments: My Appointments

Approve booking: Manage Bookings → Approve
```
