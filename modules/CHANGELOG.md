# Changelog - Appointment Booking System

## [1.0.0] - 2026-03-22

### Added

- Initial module release
- Database tables: lnt_appointment_slots, lnt_appointment_bookings
- 7 permissions for access control
- User features: view slots, book, cancel, view history
- Admin features: CRUD slots, approve/reject, mark completed, schedule view
- CSRF protection on all forms
- Permission-based menu items
- Responsive UI using C2 components
- Auto-migrations on module enable/update

### Technical Details

- Follows LNT Framework v2 standards
- Uses PermissionRegistry for access control
- CSRF validation on all POST routes
- C2 components for consistent UI
