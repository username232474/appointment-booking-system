# Appointment Booking Module

**Module slug:** `appointments`  
**Version:** 1.0.0  
**Min core version:** 2.0.0

---

## Overview

The Appointment Booking module allows users to browse available time slots and book appointments (e.g. consultation sessions). Administrators manage slot availability and handle booking approvals.

---

## Features

### User Features

- View available future appointment slots
- Book a slot (creates a pending booking)
- View personal booking history with status
- Cancel own pending or approved bookings

### Admin Features

- Create, edit, and deactivate time slots
- Approve, reject, complete, or cancel bookings
- View the daily schedule (all slots + bookings for a chosen date)
- Filter bookings by date and status

---

## Permissions

| Permission                    | Description                         |
| ----------------------------- | ----------------------------------- |
| `appointments.view`           | View slots and own booking history  |
| `appointments.book`           | Book an appointment                 |
| `appointments.cancel`         | Cancel own booking                  |
| `appointments.manage_slots`   | Create and manage time slots        |
| `appointments.approve`        | Approve, reject, or cancel bookings |
| `appointments.mark_completed` | Mark bookings as completed          |
| `appointments.view_schedule`  | View the daily schedule             |

---

## Routes

### User Routes

| Method | Path                            | Description                            |
| ------ | ------------------------------- | -------------------------------------- |
| GET    | `/appointments`                 | Landing page (redirects based on role) |
| GET    | `/appointments/book`            | Available slots list                   |
| GET    | `/appointments/book/{slot_id}`  | Booking confirmation form              |
| POST   | `/appointments/book/{slot_id}`  | Submit booking                         |
| GET    | `/appointments/my-appointments` | User's booking history                 |
| POST   | `/appointments/cancel/{id}`     | Cancel own booking                     |

### Admin Routes

| Method | Path                                    | Description                 |
| ------ | --------------------------------------- | --------------------------- |
| GET    | `/appointments/admin/slots`             | Slot list                   |
| GET    | `/appointments/admin/slots/create`      | Create slot form            |
| POST   | `/appointments/admin/slots/create`      | Save new slot               |
| GET    | `/appointments/admin/slots/edit/{id}`   | Edit slot form              |
| POST   | `/appointments/admin/slots/edit/{id}`   | Save slot edits             |
| POST   | `/appointments/admin/slots/delete/{id}` | Delete/deactivate slot      |
| GET    | `/appointments/admin/bookings`          | Booking list (with filters) |
| POST   | `/appointments/admin/approve/{id}`      | Approve booking             |
| POST   | `/appointments/admin/reject/{id}`       | Reject booking              |
| POST   | `/appointments/admin/complete/{id}`     | Mark completed              |
| GET    | `/appointments/admin/schedule`          | Daily schedule view         |

---

## Database Tables

| Table                      | Description                            |
| -------------------------- | -------------------------------------- |
| `lnt_appointment_slots`    | Available time slots created by admins |
| `lnt_appointment_bookings` | User bookings with status tracking     |

### lnt_appointment_slots

| Column             | Type       | Description                            |
| ------------------ | ---------- | -------------------------------------- |
| id                 | INT        | Primary key                            |
| slot_date          | DATE       | Date of the slot                       |
| start_time         | TIME       | Start time                             |
| end_time           | TIME       | End time                               |
| capacity           | INT        | Maximum bookings per slot (default: 1) |
| is_active          | TINYINT(1) | Whether slot is visible to users       |
| created_by_user_id | INT        | Admin who created the slot             |
| created_at         | DATETIME   | Creation timestamp                     |
| updated_at         | DATETIME   | Last update timestamp                  |

### lnt_appointment_bookings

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

---

## Business Rules

- `start_time` must be strictly less than `end_time` for every slot
- Slot availability = `capacity - count(approved bookings)`
- A user cannot have two active (non-cancelled, non-rejected) bookings for the same slot
- Approval checks capacity inside a database transaction to prevent race conditions

### Status Flow

### Valid Status Transitions

| From                 | To            | Who |
| -------------------- | ------------- | --- |
| pending → approved   | Admin         |
| pending → rejected   | Admin         |
| pending → cancelled  | User or Admin |
| approved → completed | Admin         |
| approved → cancelled | User or Admin |

---

## Installation

1. Copy module to `modules/appointments/`
2. Enable module from Modules UI
3. Migrations run automatically
4. Database tables created

No manual setup required beyond enabling the module.

---

## Usage Guide

### For Users

1. **Book an appointment:**
   - Click "Book Appointment" in sidebar
   - Select an available time slot
   - Add optional notes
   - Click "Confirm Booking"

2. **View appointments:**
   - Click "My Appointments" in sidebar
   - See all bookings with status (pending, approved, completed)

3. **Cancel appointment:**
   - Go to "My Appointments"
   - Click "Cancel" next to pending/approved booking

### For Administrators

1. **Create time slots:**
   - Click "Manage Slots" in sidebar
   - Click "New Slot"
   - Enter date, start time, end time, capacity
   - Save

2. **Manage bookings:**
   - Click "Manage Bookings" in sidebar
   - Filter by status or date
   - Approve, reject, or mark completed

3. **View daily schedule:**
   - Click "Daily Schedule" in sidebar
   - Navigate by date
   - See all slots and their bookings

---

## Security

- CSRF protection on all POST/PUT/DELETE routes
- Permission-based access control
- SQL injection prevention via prepared statements
- Output escaping with `htmlspecialchars()`

---

## Dependencies

- LNT Core v2.0.0 or higher
- Users module (core)
- Permissions module (core)
- Components module (for UI)

---

## Changelog

See [CHANGELOG.md](./CHANGELOG.md)

---

## License

Proprietary - Lebawi Net Trading PLC

---

## Author

Lebawi Net Trading PLC - Intern Program
Maintained by: agent_main
