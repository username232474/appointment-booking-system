# Appointment Booking System

Module slug: `appointments`  
Version: 1.0.0  
Min core version: 2.0.0

# Overview

The Appointment Booking System allows users to browse available time slots and book appointments. Administrators manage slot availability and handle booking approvals. This module follows LNT Framework v2 standards with CSRF protection, permission-based access, and responsive UI.

# Features

# User Features

- Register new account
- Login / Logout
- View available future appointment slots
- Book a slot (creates pending booking)
- View personal booking history with status
- Cancel own pending or approved bookings

# Admin Features

- Create, edit, and delete time slots
- Approve or reject booking requests
- Mark appointments as completed
- View daily schedule with bookings
- Filter bookings by status and date

# Permissions

| Permission                    | Description                           |
| ----------------------------- | ------------------------------------- |
| `appointments.view`           | View own bookings and available slots |
| `appointments.book`           | Book an appointment                   |
| `appointments.cancel`         | Cancel own booking                    |
| `appointments.manage_slots`   | Create/edit/delete time slots         |
| `appointments.approve`        | Approve or reject bookings            |
| `appointments.mark_completed` | Mark appointments as completed        |
| `appointments.view_schedule`  | View daily schedule                   |

# Routes

# User Routes

| Method | Path                               | Description               |
| ------ | ---------------------------------- | ------------------------- |
| GET    | `/?page=home`                      | Home page                 |
| GET    | `/?page=register`                  | Registration form         |
| POST   | `/?page=register`                  | Process registration      |
| GET    | `/?page=login`                     | Login form                |
| POST   | `/?page=login`                     | Process login             |
| GET    | `/?page=book`                      | View available slots      |
| GET    | `/?page=book_confirm&slot_id={id}` | Booking confirmation form |
| POST   | `/?page=book_confirm&slot_id={id}` | Submit booking            |
| GET    | `/?page=my_appointments`           | View user's bookings      |
| POST   | `/?page=my_appointments`           | Cancel booking            |
| GET    | `/?page=logout`                    | Logout                    |

# Admin Routes

| Method | Path                           | Description             |
| ------ | ------------------------------ | ----------------------- |
| GET    | `/?page=admin_slots`           | List all slots          |
| POST   | `/?page=admin_slots`           | Create/Delete slots     |
| GET    | `/?page=admin_slots&edit={id}` | Edit slot form          |
| POST   | `/?page=admin_slots`           | Update slot             |
| GET    | `/?page=admin_bookings`        | List all bookings       |
| POST   | `/?page=admin_bookings`        | Approve/Reject/Complete |
| GET    | `/?page=admin_schedule`        | Daily schedule view     |

# Database Tables

# lnt_appointment_slots

| Column             | Type       | Description                      |
| ------------------ | ---------- | -------------------------------- |
| id                 | INT        | Primary key                      |
| slot_date          | DATE       | Date of the slot                 |
| start_time         | TIME       | Start time                       |
| end_time           | TIME       | End time                         |
| capacity           | INT        | Maximum bookings per slot        |
| is_active          | TINYINT(1) | Whether slot is visible to users |
| created_by_user_id | INT        | Admin who created the slot       |
| created_at         | DATETIME   | Creation timestamp               |
| updated_at         | DATETIME   | Last update timestamp            |

# lnt_appointment_bookings

| Column              | Type        | Description                                   |
| ------------------- | ----------- | --------------------------------------------- |
| id                  | INT         | Primary key                                   |
| slot_id             | INT         | Foreign key to slots table                    |
| user_id             | INT         | Foreign key to users table                    |
| status              | VARCHAR(20) | pending/approved/rejected/completed/cancelled |
| note                | TEXT        | Optional user notes                           |
| approved_by_user_id | INT         | Admin who approved/rejected                   |
| approved_at         | DATETIME    | When approved                                 |
| completed_at        | DATETIME    | When completed                                |
| created_at          | DATETIME    | Creation timestamp                            |
| updated_at          | DATETIME    | Last update timestamp                         |

# Business Rules

- `start_time` must be less than `end_time` for every slot
- Slot availability = `capacity - count(pending + approved bookings)`
- User cannot have two active bookings for the same slot
- Approval checks capacity before approving
- Valid status transitions:
  - `pending → approved` (admin)
  - `pending → rejected` (admin)
  - `pending → cancelled` (user or admin)
  - `approved → completed` (admin)
  - `approved → cancelled` (user or admin)

# Installation

1. Copy module folder to `modules/appointments/`
2. Ensure database `lnt_framework` exists
3. Enable module from Modules UI
4. Migrations run automatically
5. Database tables are created

No manual setup required beyond enabling the module.

# Testing

# Test Accounts

| Username | Password | Role          |
| -------- | -------- | ------------- |
| admin    | password | Administrator |
| user     | password | Regular User  |

Or register your own account.

# Test Flow

1. Login as admin → Create time slots
2. Login as user → Book a slot
3. Login as admin → Approve the booking
4. Login as user → View approved status
5. Login as admin → Mark as completed

# File Structure

modules/appointments/
├── module.json
├── bootstrap.php
├── README.md
├── CHANGELOG.md
├── migrations/
│ ├── 20260322_01_create_slots_table.php
│ ├── 20260322_02_create_bookings_table.php
│ └── 20260322_03_seed_permissions.php
├── routes/
│ ├── home.php
│ ├── register.php
│ ├── login.php
│ ├── book.php
│ ├── book_confirm.php
│ ├── my_appointments.php
│ ├── admin_slots.php
│ ├── admin_bookings.php
│ └── admin_schedule.php
├── views/
│ ├── home.php
│ ├── register.php
│ ├── login.php
│ ├── schedule.php
│ ├── bookings/
│ │ ├── available-slots.php
│ │ ├── book-form.php
│ │ ├── my-list.php
│ │ └── admin-list.php
│ ├── slots/
│ │ └── admin-list.php
│ └── partials/
│ ├── status-badge.php
│ └── slot-card.php
└── assets/
├── css/
│ └── appointments.css
└── js/
└── appointments.js

# Security

- CSRF protection on all forms
- Permission-based access control
- Password hashing with bcrypt
- SQL injection prevention via prepared statements
- Output escaping with `htmlspecialchars()`

# Dependencies

- LNT Core v2.0.0 or higher
- MySQL database
- PHP 7.4+

## 📚 Documentation

- [Installation Guide](./docs/INSTALLATION.md)
- [User Guide](./docs/USER_GUIDE.md)
- [Admin Guide](./docs/ADMIN_GUIDE.md)
- [Deployment Guide](./docs/DEPLOYMENT.md)

# Author

Lebawi Net Trading PLC - Intern Program  
Maintained by: Intern Project 2

# License

Proprietary - Lebawi Net Trading PLC
