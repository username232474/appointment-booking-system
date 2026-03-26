# Changelog - Appointment Booking System

All notable changes to the Appointment Booking System module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.1.0] - 2026-03-25

### Added

- **Edit Slot Functionality**: Admin can now edit existing time slots
  - Edit form with pre-filled data
  - Update handler with validation
  - Edit button in slot management view
- **Status Filters**: Admin can filter bookings by status
- **Date Filters**: Admin can filter bookings by date

### Changed

- Improved slot card UI with Edit button next to Delete
- Enhanced error messages for better user feedback
- Updated admin-slots route to handle edit requests

### Fixed

- Fixed header redirect error in edit form
- Fixed double-booking prevention to count pending bookings
- Fixed capacity check when approving bookings

---

## [1.0.0] - 2026-03-22

### Added

- **Initial Module Release**
- **Database Tables**
  - `lnt_appointment_slots` - Stores available time slots
  - `lnt_appointment_bookings` - Stores user bookings
- **Permissions (7)**
  - `appointments.view` - View own bookings
  - `appointments.book` - Book appointments
  - `appointments.cancel` - Cancel own bookings
  - `appointments.manage_slots` - Create/edit slots (admin)
  - `appointments.approve` - Approve/reject bookings (admin)
  - `appointments.mark_completed` - Mark as completed (admin)
  - `appointments.view_schedule` - View daily schedule (admin)

### User Features

- User registration with email and password
- Secure login with password hashing
- View available future slots (with capacity check)
- Book appointments with optional notes
- View personal booking history with status
- Cancel own pending or approved bookings

### Admin Features

- Create time slots (date, start time, end time, capacity)
- Delete slots (removes associated bookings)
- View all slots with status
- View all bookings with user details
- Approve pending bookings
- Reject pending bookings
- Mark approved bookings as completed
- Daily schedule view with date navigation
- View booking counts per slot

### Technical Features

- CSRF protection on all POST/PUT/DELETE forms
- Permission-based access control
- Password hashing with `password_hash()`
- SQL injection prevention with prepared statements
- Output escaping with `htmlspecialchars()`
- Session-based authentication
- Responsive UI using C2 components
- Modular file structure (routes, views, assets)
- Auto-migrations on module enable

### Security

- CSRF tokens on all state-changing forms
- Permission checks on all protected routes
- SQL injection protection via PDO prepared statements
- XSS protection via output escaping

### Database

- Foreign key constraints with cascade delete
- Indexes for performance
- Timestamps for tracking
- Status enum for booking states

---

## [Unreleased]

### Planned Features

- Email notifications for booking status changes
- Recurring slots (weekly/monthly)
- Calendar view instead of list
- Export bookings to CSV
- User profile management
- Forgot password functionality

---

## Version History

| Version | Date       | Summary                       |
| ------- | ---------- | ----------------------------- |
| 1.1.0   | 2026-03-25 | Added edit slot functionality |
| 1.0.0   | 2026-03-22 | Initial stable release        |
