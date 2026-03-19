# Appointment Booking Module

**Module slug:** `appointments`  
**Version:** 1.0.0  
**Min core version:** 2.0.0

---

## Overview

The Appointment Booking module allows users to browse available time slots and book appointments (e.g. consultation sessions). Administrators manage slot availability and handle booking approvals.

---

## Features

### User

- View available future appointment slots
- Book a slot (creates a pending booking)
- View personal booking history with status
- Cancel own pending or approved bookings

### Admin

- Create, edit, and deactivate time slots
- Approve, reject, complete, or cancel bookings
- View the daily schedule (all slots + bookings for a chosen date)
- Filter bookings by date and status

---

## Permissions

| Permission                     | Description                         |
| ------------------------------ | ----------------------------------- |
| `appointments.view`            | View slots and own booking history  |
| `appointments.book`            | Book an appointment                 |
| `appointments.cancel`          | Cancel own booking                  |
| `appointments.manage_slots`    | Create and manage time slots        |
| `appointments.approve`         | Approve, reject, or cancel bookings |
| `appointments.mark_completed`  | Mark bookings as completed          |
| `appointments.view_schedule`   | View the daily schedule             |
| `appointments.manage_settings` | Manage module settings              |

---

## Routes

### User routes

| Method | Path                                        | Description               |
| ------ | ------------------------------------------- | ------------------------- |
| GET    | `/appointments/dashboard`                   | Module dashboard          |
| GET    | `/appointments/book`                        | Available slots list      |
| GET    | `/appointments/book/{slot_id}`              | Booking confirmation form |
| POST   | `/appointments/book/{slot_id}`              | Submit booking            |
| GET    | `/appointments/my-appointments`             | User's booking history    |
| POST   | `/appointments/my-appointments/{id}/cancel` | Cancel own booking        |

### Admin routes

| Method | Path                                             | Description      |
| ------ | ------------------------------------------------ | ---------------- |
| GET    | `/appointments/admin/slots`                      | Slot list        |
| GET    | `/appointments/admin/slots/create`               | Create slot form |
| POST   | `/appointments/admin/slots/create`               | Save new slot    |
| GET    | `/appointments/admin/slots/{id}/edit`            | Edit slot form   |
| POST   | `/appointments/admin/slots/{id}/edit`            | Save slot edits  |
| POST   | `/appointments/admin/slots/{id}/deactivate`      | Deactivate slot  |
| GET    | `/appointments/admin/appointments`               | Booking list     |
| POST   | `/appointments/admin/appointments/{id}/approve`  | Approve booking  |
| POST   | `/appointments/admin/appointments/{id}/reject`   | Reject booking   |
| POST   | `/appointments/admin/appointments/{id}/complete` | Mark completed   |
| POST   | `/appointments/admin/appointments/{id}/cancel`   | Admin cancel     |
| GET    | `/appointments/admin/schedule`                   | Daily schedule   |

---

## Database Tables

- `lnt_appointment_slots` — available time slots
- `lnt_appointment_bookings` — user bookings

See `database_table_structure.md` in the project root for full schema.

---

## Business Rules

- `start_time` must be strictly less than `end_time` for every slot.
- Slot availability = `capacity − count(approved bookings)`.
- A user cannot have two active (non-cancelled, non-rejected) bookings for the same slot.
- Approval checks capacity inside a database transaction to prevent race conditions.
- Valid status transitions:
  - `pending → approved` (admin)
  - `pending → rejected` (admin)
  - `pending → cancelled` (user or admin)
  - `approved → completed` (admin)
  - `approved → cancelled` (user or admin)

---

## Setup

The module auto-runs migrations on first load (or when the version changes). No manual setup is required beyond enabling the module.
