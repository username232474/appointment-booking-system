# Administrator Guide - Appointment Booking System

This guide explains how to manage the Appointment Booking System as an administrator.

---

## 📖 Table of Contents

1. [Accessing Admin Features](#accessing-admin-features)
2. [Managing Time Slots](#managing-time-slots)
3. [Managing Bookings](#managing-bookings)
4. [Viewing Daily Schedule](#viewing-daily-schedule)
5. [System Status](#system-status)
6. [User Management](#user-management)
7. [Best Practices](#best-practices)

---

## 🔑 Accessing Admin Features

### Login as Admin

1. Go to the login page
2. Enter admin credentials:
   - Username: `admin`
   - Password: `password`

### Admin Menu

After logging in as admin, you'll see additional menu items:
Home | Book Appointment | My Appointments | Manage Slots | Manage Bookings | Daily Schedule | Logout

### Admin vs Regular User

| Feature          | Admin | Regular User |
| ---------------- | ----- | ------------ |
| Book Appointment | ✅    | ✅           |
| My Appointments  | ✅    | ✅           |
| Manage Slots     | ✅    | ❌           |
| Manage Bookings  | ✅    | ❌           |
| Daily Schedule   | ✅    | ❌           |

---

## ⏰ Managing Time Slots

### Creating a New Slot

#### Step 1: Click "Manage Slots"

In the admin menu, click **Manage Slots**.

#### Step 2: Fill the Form

┌─────────────────────────────────────────────────────────┐
│ Create New Slot │
├─────────────────────────────────────────────────────────┤
│ Date: [2026-03-27] │
│ Start Time: [10:00] │
│ End Time: [11:00] │
│ Capacity: [2] (max people per slot) │
│ │
│ [Create Slot] │
└─────────────────────────────────────────────────────────┘

#### Step 3: Submit

Click **Create Slot**. The new slot appears in the list.

### Slot Creation Rules

| Rule           | Explanation                  |
| -------------- | ---------------------------- |
| **Date**       | Must be today or future date |
| **Start Time** | Must be before End Time      |
| **End Time**   | Must be after Start Time     |
| **Capacity**   | Minimum 1, maximum unlimited |

### Editing a Slot

#### Step 1: Find the Slot

In the Manage Slots list, locate the slot you want to edit.

#### Step 2: Click "Edit"

Click the **Edit** button next to the slot.

#### Step 3: Modify Details

Update date, time, capacity, or active status.

#### Step 4: Save Changes

Click **Update Slot**.

### Deleting a Slot

#### ⚠️ Warning

Deleting a slot also deletes all associated bookings.

#### Step 1: Find the Slot

In the Manage Slots list, locate the slot.

#### Step 2: Click "Delete"

Click the **Delete** button.

#### Step 3: Confirm

Click **OK** on the confirmation popup.

### Slot Status

| Status       | Meaning                                |
| ------------ | -------------------------------------- |
| **Active**   | Visible to users for booking           |
| **Inactive** | Hidden from users (bookings preserved) |

---

## 📋 Managing Bookings

### Viewing All Bookings

#### Step 1: Click "Manage Bookings"

In the admin menu, click **Manage Bookings**.

#### Step 2: View the List

You'll see all bookings from all users:
┌─────────────────────────────────────────────────────────────────────────┐
│ Manage Bookings │
├─────────────────────────────────────────────────────────────────────────┤
│ Date │ Time │ User │ Status │ Notes │ Actions │
├────────────┼────────────┼─────────┼──────────┼──────────────┼───────────┤
│ Mar 27 │ 10:00-11:00│ john │ Pending │ First visit │[Approve] │
│ │ │ │ │ │[Reject] │
├────────────┼────────────┼─────────┼──────────┼──────────────┼───────────┤
│ Mar 27 │ 14:00-15:00│ jane │ Approved │ │[Complete] │
└─────────────────────────────────────────────────────────────────────────┘

### Approving a Booking

#### Step 1: Find Pending Booking

Look for bookings with **Pending** status.

#### Step 2: Click "Approve"

Click the **Approve** button.

#### Step 3: Confirmation

The status changes to **Approved**. The user will see this in their My Appointments.

### Rejecting a Booking

#### Step 1: Find Pending Booking

Look for bookings with **Pending** status.

#### Step 2: Click "Reject"

Click the **Reject** button.

#### Step 3: Confirmation

The status changes to **Rejected**. The user will see the rejection.

### Marking as Completed

#### Step 1: Find Approved Booking

Look for bookings with **Approved** status.

#### Step 2: Click "Complete"

Click the **Complete** button.

#### Step 3: Confirmation

The status changes to **Completed**. This should be done after the appointment actually happens.

### Filtering Bookings

Use the filters at the top:

- **Filter by Status:** Show only Pending, Approved, Rejected, etc.
- **Filter by Date:** Show bookings for a specific date

---

## 📆 Viewing Daily Schedule

### Step 1: Click "Daily Schedule"

In the admin menu, click **Daily Schedule**.

### Step 2: Select a Date

┌─────────────────────────────────────────────────────────┐
│ Daily Schedule: Monday, March 27, 2026 │
│ [← Previous] [Today] [Next →] │
├─────────────────────────────────────────────────────────┤
│ ┌─────────────────────────────────────────────────────┐ │
│ │ 10:00 - 11:00 │ │
│ │ Capacity: 2 | Booked: 1 │ │
│ │ Bookings: john (approved) │ │
│ └─────────────────────────────────────────────────────┘ │
│ ┌─────────────────────────────────────────────────────┐ │
│ │ 14:00 - 15:00 │ │
│ │ Capacity: 1 | Booked: 1 │ │
│ │ Bookings: jane (approved) │ │
│ └─────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘

### Navigation

| Button         | Action            |
| -------------- | ----------------- |
| **← Previous** | Show previous day |
| **Today**      | Show current date |
| **Next →**     | Show next day     |

---

## 📊 System Status

On the home page, admins see system statistics:
┌─────────────────────────────────────────────────────────┐
│ System Status │
├─────────────────────────────────────────────────────────┤
│ 📅 Total Slots: 15 │
│ 📋 Total Bookings: 42 │
│ ⏳ Pending Approvals: 3 │
└─────────────────────────────────────────────────────────┘

### What Each Stat Means

| Stat                  | Description                            |
| --------------------- | -------------------------------------- |
| **Total Slots**       | Number of time slots created           |
| **Total Bookings**    | Number of bookings made (all statuses) |
| **Pending Approvals** | Bookings waiting for your approval     |

---

## 👥 User Management

### Viewing Users

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select `lnt_framework` database
3. Click `users` table

### Adding a User

Users can register themselves via the registration page.

### Disabling a User

In the `users` table, set `is_active` to `0` to disable an account.

---

## ✅ Best Practices

### Slot Management

- Create slots at least 1 week in advance
- Set appropriate capacity based on resources
- Deactivate (don't delete) slots with existing bookings
- Create recurring slots for regular availability

### Booking Management

- Approve bookings within 24 hours
- Notify users if you need to cancel an approved booking
- Mark completed after appointments happen
- Keep notes for reference

### Security

- Change default admin password after first login
- Regularly review the `users` table for unauthorized accounts
- Monitor the `bookings` table for suspicious activity
- Backup database daily

### Performance

- Use filters to view specific dates instead of all bookings
- Delete old completed bookings periodically (optional)
- Archive data older than 1 year if needed

---

## ❓ Frequently Asked Questions

### Q: Can I create recurring slots (weekly/monthly)?

**A:** Currently, slots must be created individually. Recurring slots will be added in a future update.

### Q: What happens if I approve a booking after the slot is full?

**A:** The system prevents this by checking capacity before approval.

### Q: Can I cancel a booking after it's approved?

**A:** Yes, you can reject an approved booking if needed.

### Q: How do I view bookings for a specific date?

**A:** Use the filter in Manage Bookings or go to Daily Schedule.

### Q: Can I export booking data?

**A:** Currently, you can view data in the table. Export feature coming soon.

### Q: How do I reset a user's password?

**A:** Update the password_hash in the users table using phpMyAdmin.

---

## 📞 Support

For technical issues:

1. Check Apache and MySQL logs
2. Review the [Installation Guide](./INSTALLATION.md)
3. Contact your system administrator
