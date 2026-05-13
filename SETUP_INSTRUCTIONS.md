# Hotel Management System - Setup Instructions

## Quick Start (3 Easy Steps)

### Step 1: Access the Setup Script
Open your browser and go to:
```
http://localhost/Hotel-Management-System-main/setup.php
```

**What it does:**
- ✓ Creates the database `derickhotel`
- ✓ Creates 4 tables (room, staff, roombook, payment)
- ✓ Inserts sample data (8 rooms, 7 staff, 4 bookings, 3 payments)
- ✓ Verifies everything is set up correctly

### Step 2: Visit Admin Dashboard
Go to:
```
http://localhost/Hotel-Management-System-main/admin/dashboard.php
```

**You should see:**
- Total rooms (8)
- Total staff (7)
- Profit from payments ($55,920)
- Charts showing booking statistics

### Step 3: Add New Data
- **Add Staff**: admin/staff.php
- **Add Rooms**: admin/room.php
- **Add Bookings**: admin/roombook.php

## Database Schema

### room table
- id (Primary Key)
- type (e.g., "Superior Room", "Deluxe Room")
- bedding (e.g., "Single", "Double", "Triple", "Quad")
- created_at

### staff table
- id (Primary Key)
- full_name
- position (Manager, Cook, Helper, cleaner, weighter)
- created_at

### roombook table (Reservations)
- id (Primary Key)
- Name, Email, Country, Phone
- RoomType, Bed, NoofRoom
- Meal (Room only, Breakfast, Half Board, Full Board)
- cin (check-in date), cout (check-out date)
- nodays (number of days)
- stat (NotConfirm or Confirm)
- created_at

### payment table
- id (Primary Key)
- Name, Email, RoomType, Bed, NoofRoom
- cin, cout, noofdays
- roomtotal, bedtotal, mealtotal
- finaltotal
- created_at

## Security Features (Recently Added)

✓ **SQL Injection Protection** - All queries use prepared statements with parameterized binding
✓ **Input Validation** - GET parameters converted to integers, POST data trimmed
✓ **Error Handling** - Database errors now displayed for debugging
✓ **Syntax Fixes** - Fixed missing semicolons and SQL syntax errors

## Troubleshooting

### Still seeing empty values?
1. Make sure you ran setup.php first
2. Check that database is "derickhotel" (verify in config.php)
3. Visit admin/dashboard.php and check for error messages

### Database connection error?
- Open config.php
- Verify these settings:
  ```php
  $server = "localhost";
  $username = "root";
  $password = "";
  $database = "derickhotel";
  ```

### Can't add new data?
- Try adding via the admin forms (staff.php, room.php, etc.)
- Check browser console for error messages
- Database should accept data and redirect on success

## Sample Data Included

After setup.php runs, you get:

**Rooms (8 total):**
- 3x Superior Room (Single, Double, Triple)
- 2x Deluxe Room (Single, Double)
- 2x Guest House (Double, Quad)
- 1x Single Room

**Staff (7 total):**
- Ahmed Hassan (Manager)
- Fatima Ali (Cook)
- Mohamed Ibrahim (Helper)
- Zainab Ahmed (cleaner)
- Karim Hassan (weighter)
- Sarah Mohammed (Manager)
- Layla Ibrahim (Cook)

**Bookings (4 total) & Payments (3 total)**
- John Smith: $15,900
- Maria Garcia: $26,160
- Hassan Ali: $13,860
- **Total Revenue: $55,920**

## API Endpoints (Admin Pages)

- Dashboard: `/admin/dashboard.php` - View statistics
- Staff: `/admin/staff.php` - Manage staff
- Rooms: `/admin/room.php` - Manage rooms
- Bookings: `/admin/roombook.php` - Manage reservations
- Payments: `/admin/payment.php` - View payments
- Edit Booking: `/admin/roombookedit.php?id=X`
- Delete Operations: `/admin/*delete.php?id=X`

## Next Steps

1. ✓ Run setup.php to initialize database
2. ✓ Check dashboard for sample data
3. ✓ Add more rooms/staff/bookings as needed
4. ✓ Monitor payments through admin panel
