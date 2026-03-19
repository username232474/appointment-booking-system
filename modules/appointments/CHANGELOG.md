# Changelog – Appointment Booking Module

All notable changes to this module are documented here.

---

## [1.0.0] – 2026-03-19

### Added

- Initial release of the Appointment Booking module.
- `module.json` with slug `appointments`, version `1.0.0`, `v2_ready: true`.
- `bootstrap.php`: registers 8 permissions, menu items, asset routes, migration runner, and all route files.
- Migration: `20260319_create_appointment_slots.php` — creates `lnt_appointment_slots` table.
- Migration: `20260319_create_appointment_bookings.php` — creates `lnt_appointment_bookings` table.
- Migration: `20260319_seed_appointments_permissions.php` — seeds 8 permissions into core `permissions` table.
- `helpers.php`: shared helper functions (`apptApprovedCount`, `apptSlotAvailability`, `apptIsValidTransition`, `e`, `apptRenderLayout`, flash helpers).
- Routes:
  - `routes/dashboard.php` — module dashboard with summary stats.
  - `routes/slots.php` — admin slot CRUD (list, create, edit, deactivate).
  - `routes/book.php` — user booking flow (available slots, confirmation form, submit).
  - `routes/my_appointments.php` — user booking history and cancel.
  - `routes/admin_appointments.php` — admin booking management (approve, reject, complete, cancel) and daily schedule.
- Views:
  - `views/dashboard.php` — stats cards and quick links.
  - `views/slots/list.php` — slot list with date filter.
  - `views/slots/form.php` — create/edit slot form.
  - `views/partials/slot_row.php` — reusable slot table row.
  - `views/book/available.php` — available slots for users.
  - `views/book/form.php` — booking confirmation form.
  - `views/my_appointments.php` — user booking history with cancel action.
  - `views/admin/appointments.php` — admin booking list with approve/reject/complete/cancel actions.
  - `views/admin/schedule.php` — daily schedule view.
- Assets:
  - `assets/css/appointments.css` — module styles using C2 design tokens.
  - `assets/js/appointments.js` — progressive enhancement (flash auto-dismiss, time validation, date picker default).
- Security: all POST routes use CSRF validation; all routes check `isLoggedIn()` and `hasPermission()`; all output escaped with `htmlspecialchars`.
- Double-booking prevention: capacity check inside a database transaction on approval.
- Pagination on booking lists (20/25 items per page).
- Empty states on all list views.
- Dashboard block registered in `$GLOBALS['lnt_dashboard_blocks']`.
