# Derrick Hotel Management System - Complete Admin Guide

## 🎯 Overview

**Derrick Hotel Management System** is a production-ready, enterprise-grade hotel management solution built with PHP and MySQL. It provides a comprehensive admin dashboard with complete hotel operations management.

### Key Features
- ✅ Multi-user authentication with role-based access
- ✅ Complete dashboard with real-time analytics
- ✅ Guest management
- ✅ Room management with status tracking
- ✅ Booking management with confirmation workflow
- ✅ Housekeeping task management
- ✅ Payment processing and history
- ✅ Financial reports and analytics
- ✅ Staff management
- ✅ System settings and configuration

---

## 🚀 Quick Start (3 Steps)

### Step 1: Run Setup Script
Navigate to the root folder and open `setup_admin.php` in your browser:
```
http://localhost/Hotel-Management-System-main/setup_admin.php
```

This will:
- Create all necessary database tables
- Initialize default admin user
- Add sample room data and pricing

### Step 2: Login to Admin Panel
Visit the admin panel:
```
http://localhost/Hotel-Management-System-main/admin/
```

Default credentials:
- **Username:** `admin`
- **Password:** `admin123`

### Step 3: Start Managing
You're now ready to manage your hotel! Access all modules from the sidebar navigation.

---

## 📋 System Architecture

### Database Structure
```
Database: Hotel-Management-System
Tables:
├── users (Admin/Staff authentication)
├── guest (Guest profiles)
├── room (Room inventory)
├── room_status (Real-time room status)
├── room_rates (Dynamic pricing)
├── roombook (Booking records)
├── payment (Payment history)
├── housekeeping (Task management)
└── staff (Staff profiles)
```

### File Structure
```
Hotel-Management-System-main/
├── admin/
│   ├── login.php           (Authentication)
│   ├── logout.php          (Session cleanup)
│   ├── index.php           (Redirect to dashboard)
│   ├── dashboard.php       (Main analytics dashboard)
│   ├── guests.php          (Guest management)
│   ├── rooms.php           (Room management)
│   ├── bookings.php        (Booking management)
│   ├── housekeeping.php    (Task management)
│   ├── payments.php        (Payment records)
│   ├── reports.php         (Analytics & reports)
│   ├── staff.php           (Staff management)
│   ├── settings.php        (System configuration)
│   ├── layout_header.php   (Common header template)
│   ├── layout_footer.php   (Common footer template)
│   └── css/                (CSS stylesheets)
├── css/
│   └── admin-dashboard.css (Main styling)
├── config.php              (Database configuration)
├── setup_admin.php         (Database initialization)
└── index.php               (Public landing page)
```

---

## 🔐 Security Features

### Authentication
- Session-based authentication with login.php
- Password hashing using PHP's `password_hash()`
- Session timeout protection
- Automatic redirect to login for unauthenticated access

### SQL Injection Prevention
- All database queries use prepared statements
- Parameter binding with `mysqli_stmt_bind_param()`
- No string interpolation in SQL queries

### User Roles
Three role types available:
1. **Admin** - Full system access
2. **Receptionist** - Booking and guest management
3. **Staff** - Limited operational access

---

## 📊 Admin Panel Modules

### 1. Dashboard
**URL:** `/admin/dashboard.php`

Key Statistics:
- Total Rooms
- Available Rooms
- Total Bookings
- Revenue Overview
- Check-ins/Check-outs Today
- Occupancy Rate
- Staff Count

Visualizations:
- Bookings by Room Type (Doughnut Chart)
- Revenue Trend (Line Chart)
- Recent Bookings Table

### 2. Guest Management
**URL:** `/admin/guests.php`

Features:
- Add new guest
- View guest list
- Edit guest information
- Delete guest records
- Guest profile includes:
  - Name, email, phone
  - Country, ID number
  - Address, notes

### 3. Room Management
**URL:** `/admin/rooms.php`

Features:
- Add new room
- View all rooms
- Room types: Superior, Deluxe, Guest House, Single
- Bedding options: Single, Double, Triple, Quad
- Room status tracking

### 4. Booking Management
**URL:** `/admin/bookings.php`

Features:
- View all bookings
- Filter by status (All, Confirmed, Pending)
- Check-in and check-out dates
- Booking confirmation workflow
- Revenue tracking
- Edit/Delete bookings

### 5. Housekeeping
**URL:** `/admin/housekeeping.php`

Features:
- Task management
- Priority levels (High, Medium, Normal)
- Task status (Pending, In Progress, Completed)
- Staff assignment
- Daily task scheduling

### 6. Payments
**URL:** `/admin/payments.php`

Features:
- Payment records
- Revenue statistics
- Payment breakdown (room, meal, extras)
- Invoice generation
- Export functionality

### 7. Reports
**URL:** `/admin/reports.php`

Features:
- Custom date range filtering
- Daily revenue reports
- Occupancy rate analysis
- Booking statistics
- Revenue charts and tables
- Export reports

### 8. Staff Management
**URL:** `/admin/staff.php`

Features:
- Staff directory
- Position tracking
- Salary management
- Add/Edit/Delete staff
- Performance tracking

### 9. Settings
**URL:** `/admin/settings.php`

Configuration Options:
- Hotel information (name, address, contact)
- System settings (date format, timezone, currency)
- Email notifications
- Backup configuration
- Room types and pricing management
- User account management

---

## 🛠️ Setup Instructions

### Prerequisites
- XAMPP or similar (PHP 7.x+, MySQL/MariaDB)
- Web browser
- Administrator access

### Installation Steps

1. **Extract Project**
   - Extract the project to `C:\xampp\htdocs\`

2. **Configure Database**
   - Open `config.php`
   - Update database credentials if different:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'Hotel-Management-System');
   ```

3. **Create Database**
   - Open phpMyAdmin
   - Create database: `Hotel-Management-System`
   - Or let `setup_admin.php` create tables automatically

4. **Run Setup**
   - Visit: `http://localhost/Hotel-Management-System-main/setup_admin.php`
   - Wait for completion message

5. **Access Admin Panel**
   - Visit: `http://localhost/Hotel-Management-System-main/admin/`
   - Login with default credentials

---

## 👥 User Management

### Creating New Users

1. Go to Settings → User Accounts
2. Click "Add New User"
3. Enter credentials
4. Select role (Admin/Receptionist/Staff)
5. Save

### Changing Password
1. Go to Settings
2. Find your account
3. Click "Edit"
4. Update password
5. Save

### Deleting Users
1. Go to Settings → User Accounts
2. Find user
3. Click "Delete"
4. Confirm action

---

## 💾 Database Backup & Restore

### Automated Backup
1. Go to Settings
2. Select backup frequency
3. Backups run automatically

### Manual Backup
Via phpMyAdmin:
1. Select database `Hotel-Management-System`
2. Click "Export"
3. Save SQL file

### Restore from Backup
1. Go to phpMyAdmin
2. Select database
3. Click "Import"
4. Choose SQL file
5. Execute

---

## 📱 Responsive Design

The admin panel is fully responsive:
- **Desktop** (1200px+): Full sidebar (280px) + content area
- **Tablet** (768px-1199px): Collapsed sidebar (80px) + content area
- **Mobile** (<768px): Bottom navigation + full-width content

---

## 🔧 Troubleshooting

### Issue: "Cannot connect to database"
**Solution:**
- Check MySQL is running (XAMPP Control Panel)
- Verify database credentials in `config.php`
- Ensure database `Hotel-Management-System` exists

### Issue: "Login page keeps redirecting"
**Solution:**
- Clear browser cookies
- Check `admin/login.php` has correct session setup
- Verify `config.php` is properly configured

### Issue: "Dashboard shows empty values"
**Solution:**
- Run `setup_admin.php` to populate tables
- Check database tables exist (phpmyadmin)
- Verify sample data was created

### Issue: "Cannot upload/modify data"
**Solution:**
- Check MySQL user has proper permissions
- Verify file permissions on server
- Check MySQL error logs

---

## 📞 Support & Maintenance

### Regular Maintenance
1. **Weekly:** Review reports and bookings
2. **Monthly:** Backup database, review staff performance
3. **Quarterly:** Update room rates, audit payments
4. **Annually:** Full system audit, security review

### Performance Optimization
- Add indexes to frequently searched columns
- Archive old records (> 2 years)
- Monitor database size
- Clean up unused media files

### Security Updates
- Change default admin password
- Update user permissions regularly
- Monitor access logs
- Keep PHP/MySQL updated

---

## 🎨 Customization

### Color Scheme
Edit `/css/admin-dashboard.css`:
```css
:root {
    --primary: #1e3a8a;      /* Main blue */
    --secondary: #3b82f6;    /* Light blue */
    --success: #10b981;      /* Green */
    --danger: #ef4444;       /* Red */
    --warning: #f59e0b;      /* Orange */
}
```

### Branding
Update `/admin/layout_header.php`:
```php
<h2><i class="fas fa-hotel"></i> Your Hotel Name</h2>
```

---

## 📄 License & Credits

This system is built with:
- **PHP 7.x** - Server-side logic
- **MySQL/MariaDB** - Database
- **Bootstrap 5.2** - Responsive framework
- **Chart.js** - Data visualization
- **Font Awesome 6** - Icons
- **SweetAlert2** - User notifications

---

## ✅ Checklist Before Going Live

- [ ] Change default admin password
- [ ] Configure email notifications
- [ ] Set correct hotel information in settings
- [ ] Define room types and pricing
- [ ] Create staff accounts
- [ ] Test all booking workflows
- [ ] Verify payment processing
- [ ] Setup automated backups
- [ ] Test mobile responsiveness
- [ ] Configure security settings

---

**Version:** 1.0.0  
**Last Updated:** 2024  
**Support:** Contact your system administrator

