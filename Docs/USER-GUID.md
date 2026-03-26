---

##  `USER_GUIDE.md` - End User Manual

**File Location:** `C:\xampp\htdocs\lnt-internship-projects-2026\docs\USER_GUIDE.md`

```markdown
# User Guide - Appointment Booking System

This guide explains how to use the Appointment Booking System as a regular user (customer).

---

## 📖 Table of Contents

1. [Accessing the System](#accessing-the-system)
2. [Creating an Account](#creating-an-account)
3. [Logging In](#logging-in)
4. [Booking an Appointment](#booking-an-appointment)
5. [Viewing Your Appointments](#viewing-your-appointments)
6. [Canceling an Appointment](#canceling-an-appointment)
7. [Understanding Booking Statuses](#understanding-booking-statuses)
8. [Logging Out](#logging-out)
9. [Frequently Asked Questions](#frequently-asked-questions)

---

## 🌐 Accessing the System

### URL

http://localhost/lnt-internship-projects-2026/

### Navigation Menu

| Menu Item            | What it Does                  |
| -------------------- | ----------------------------- |
| **Home**             | Returns to the main page      |
| **Book Appointment** | View and book available slots |
| **My Appointments**  | View your booking history     |
| **Login**            | Sign in to your account       |
| **Register**         | Create a new account          |

---

## 📝 Creating an Account

### Step 1: Click "Register"

On the home page, click the **Register** button.

### Step 2: Fill the Form

┌─────────────────────────────────┐
│ Create New Account │
├─────────────────────────────────┤
│ Username _: [] │
│ Email _: [] │
│ Full Name: [] │
│ Password _: [] │
│ Confirm _: [_______________] │
│ │
│ [ Register ] │
└─────────────────────────────────┘

### Step 3: Requirements

| Field        | Requirement                      |
| ------------ | -------------------------------- |
| **Username** | At least 3 characters, no spaces |
| **Email**    | Valid email format               |
| **Password** | At least 4 characters            |

### Step 4: Submit

Click **Register**. You'll see a success message.

---

## 🔐 Logging In

### Step 1: Click "Login"

On the home page, click the **Login** button.

### Step 2: Enter Credentials

┌─────────────────────────────────┐
│ Login │
├─────────────────────────────────┤
│ Username: [] │
│ Password: [] │
│ │
│ [ Login ] │
└─────────────────────────────────┘

### Step 3: Successful Login

After logging in, you'll see:

- Your name in the top right corner
- Additional menu options: **Book Appointment**, **My Appointments**

---

## 📅 Booking an Appointment

### Step 1: Navigate to Book Appointment

After logging in, click **Book Appointment** in the menu.

### Step 2: View Available Slots

You'll see a grid of available time slots:
┌─────────────────────────────────────────────────────┐
│ Available Appointment Slots │
├─────────────────────────────────────────────────────┤
│ ┌─────────────────┐ ┌─────────────────┐ │
│ │ Monday, Mar 27 │ │ Tuesday, Mar 28 │ │
│ │ 10:00 - 11:00 │ │ 14:00 - 15:00 │ │
│ │ Capacity: 2 │ │ Capacity: 1 │ │
│ │ Available: 2 │ │ Available: 1 │ │
│ │ [Book Now] │ │ [Book Now] │ │
│ └─────────────────┘ └─────────────────┘ │
└─────────────────────────────────────────────────────┘

### Step 3: Select a Slot

Click **Book Now** on your preferred slot.

### Step 4: Confirm Booking

┌─────────────────────────────────┐
│ Confirm Booking │
├─────────────────────────────────┤
│ Date: Monday, March 27, 2026 │
│ Time: 10:00 AM - 11:00 AM │
│ │
│ Additional Notes (Optional): │
│ [_____________________________] │
│ │
│ [Confirm Booking] [Cancel] │
└─────────────────────────────────┘

### Step 5: Add Notes (Optional)

You can add any special requests or information.

### Step 6: Submit

Click **Confirm Booking**. You'll see a success message.

---

## 📋 Viewing Your Appointments

### Step 1: Click "My Appointments"

After logging in, click **My Appointments** in the menu.

### Step 2: View Your Bookings

You'll see a table of all your appointments:
┌─────────────────────────────────────────────────────────────┐
│ My Appointments │
├─────────────────────────────────────────────────────────────┤
│ Date │ Time │ Status │ Notes │ Actions │
├────────────┼────────────┼──────────┼────────────┼──────────┤
│ Mar 27 │ 10:00-11:00│ Pending │ First visit│ [Cancel] │
│ Mar 25 │ 14:00-15:00│ Approved │ │ [Cancel] │
│ Mar 20 │ 09:00-10:00│ Completed│ Checkup │ │
└─────────────────────────────────────────────────────────────┘

### Status Indicators

| Status        | Color  | Meaning                    |
| ------------- | ------ | -------------------------- |
| **Pending**   | Yellow | Waiting for admin approval |
| **Approved**  | Green  | Booking confirmed          |
| **Rejected**  | Red    | Booking denied             |
| **Completed** | Blue   | Appointment finished       |
| **Cancelled** | Gray   | You cancelled              |

---

## ❌ Canceling an Appointment

### Step 1: Go to My Appointments

Click **My Appointments** in the menu.

### Step 2: Find Your Booking

Look for a booking with status **Pending** or **Approved**.

### Step 3: Click Cancel

Click the **Cancel** button next to the booking.

### Step 4: Confirm

A popup will ask: "Cancel this appointment?" Click **OK**.

### Step 5: Success

The status will change to **Cancelled**.

---

## 📊 Understanding Booking Statuses

### Status Flow

1. PENDING ← You book an appointment
   ↓

2. APPROVED ← Admin confirms your booking
   ↓

3. COMPLETED ← After appointment happens

### Alternative Paths

PENDING → REJECTED (Admin denies your request)
PENDING → CANCELLED (You cancel before approval)
APPROVED → CANCELLED (You cancel after approval)

---

## 🚪 Logging Out

### Step 1: Click "Logout"

In the top right corner, click **Logout (yourname)**.

### Step 2: Confirmation

You'll be redirected to the home page.

---

## ❓ Frequently Asked Questions

### Q: How do I know if my booking was approved?

**A:** Check **My Appointments**. The status will change from "Pending" to "Approved".

### Q: Can I cancel an approved booking?

**A:** Yes, as long as it hasn't been marked as "Completed".

### Q: Why can't I see any available slots?

**A:** Either no slots have been created, or all slots are fully booked.

### Q: How far in advance can I book?

**A:** You can book slots up to 30 days in advance.

### Q: What happens if I don't show up?

**A:** The admin can mark your appointment as "No Show" or leave it as "Approved".

### Q: Can I book multiple appointments for the same day?

**A:** Yes, as long as the slots are available and don't overlap.

### Q: How do I change my password?

**A:** Currently, password changes must be done by an admin. This feature will be added in a future update.

### Q: What if I forget my password?

**A:** Contact your system administrator to reset your password.

---

## 📞 Need Help?

If you encounter any issues:

1. Check your internet connection
2. Clear your browser cache
3. Contact your system administrator.
