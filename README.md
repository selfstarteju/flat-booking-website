# 🏢 FlatBooks — Flat Booking Website

> A full-featured, premium flat-booking web application built with **PHP**, **MySQL**, and **Bootstrap 5**, featuring a glassmorphic UI design, multi-role dashboards, and a complete admin management panel.

---

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Installation & Setup](#installation--setup)
- [Default Login Credentials](#default-login-credentials)
- [User Roles](#user-roles)
- [Screenshots Overview](#screenshots-overview)
- [Database Schema](#database-schema)

---

## ✨ Features

### For Tenants (Users)
- Browse & search verified property listings with filters (location, type, price)
- View detailed property pages with image carousel, amenities & Google Maps
- Request bookings and track their status
- Pay for approved bookings and download printable invoices
- Save properties to a personal wishlist
- Manage profile settings

### For Property Owners
- List new properties with multi-image upload, amenities, and map coordinates
- Edit existing property listings including image management
- View and manage incoming booking requests (approve / reject)
- Owner dashboard with earnings and booking statistics
- Delete property listings with full data cleanup

### For Admins
- Overview dashboard with platform statistics
- Approve or reject pending property listings
- Manage all users (view & delete)
- Manage all properties (view & delete)
- View all bookings across the platform with invoice access

### General
- Premium Glassmorphism UI design
- Fully responsive layout (mobile-friendly)
- Dynamic active navigation links
- Session-based authentication with role-based access control
- Secure password hashing (bcrypt)
- Input sanitization on all forms

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.x |
| Database | MySQL 5.7+ / MariaDB |
| Frontend | HTML5, CSS3, Bootstrap 5.3 |
| Icons | Bootstrap Icons 1.11 |
| Fonts | Google Fonts — Outfit |
| Maps | Google Maps Embed API |

---

## 📁 Project Structure

```
flat-booking-website/
├── admin/
│   ├── includes/
│   │   └── admin_sidebar.php     # Shared admin sidebar component
│   ├── dashboard.php             # Admin overview & property approvals
│   ├── manage_users.php          # View & delete users
│   ├── manage_properties.php     # View & delete properties
│   └── manage_bookings.php       # View all bookings & invoices
│
├── assets/
│   └── css/
│       └── style.css             # Global stylesheet (glassmorphic theme)
│
├── includes/
│   ├── config.php                # DB connection, session, sanitize()
│   ├── header.php                # Global navbar + HTML head
│   └── footer.php                # Global footer + scripts
│
├── uploads/                      # Property images (auto-created)
│
├── index.php                     # Homepage
├── register.php                  # User / Owner registration
├── login.php                     # Login for all roles
├── logout.php                    # Session destroy
├── properties.php                # Search & browse listings
├── property_details.php          # Single property page
├── book_property.php             # Submit booking request
├── booking_action.php            # Owner approve/reject booking
├── my_bookings.php               # Tenant booking history + payment
├── generate_invoice.php          # Printable PDF-style invoice
├── wishlist.php                  # Saved properties list
├── wishlist_action.php           # Toggle wishlist
├── dashboard.php                 # Tenant dashboard
├── owner_dashboard.php           # Owner dashboard
├── my_properties.php             # Owner's listed properties
├── add_property.php              # Add new property listing
├── edit_property.php             # Edit existing property listing
├── delete_property.php           # Delete property + cleanup
├── profile.php                   # Profile settings
├── about.php                     # About FlatBooks page
├── contact.php                   # Contact form + map
├── faq.php                       # FAQ accordion
├── terms.php                     # Terms & Conditions
└── database.sql                  # Database schema + default admin
```

---

## ⚙️ Installation & Setup

### 1. Prerequisites
- A local server: **XAMPP**, **WAMP**, or **Laragon** (PHP 8+ & MySQL)
- A web browser

### 2. Clone / Copy the Project
Place the `flat-booking-website` folder inside your server's web root:
- XAMPP: `C:/xampp/htdocs/flat-booking-website/`
- Laragon: `C:/laragon/www/flat-booking-website/`

### 3. Create the Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **New** and create a database named: `flat_booking`
3. Select `flat_booking`, go to the **SQL** tab
4. Open `database.sql` from the project folder and paste its contents
5. Click **Go** to execute

### 4. Add Real-Life Sample Data (Recommended)
After importing `database.sql`, also import the seed data for a fully populated demo:
1. In phpMyAdmin, select `flat_booking` → go to **SQL** tab
2. Open `seed_data.sql` and paste its contents
3. Click **Go**

This will add:
- **6 Property Owners** across Mumbai, Pune, Bangalore, Hyderabad, Gurgaon & Chennai
- **6 Tenants** 
- **15 Properties** (13 approved, 2 pending) — all with real Indian locations, coordinates & Unsplash images
- **12 Bookings** (approved/pending/rejected, paid & unpaid)
- **12 Wishlist** entries

### 4. Configure Database Connection
Open `includes/config.php` and verify / update:
```php
$host = 'localhost';
$db   = 'flat_booking';
$user = 'root';       // your MySQL username
$pass = '';           // your MySQL password (blank for XAMPP default)
```

### 5. Create Uploads Folder
Ensure the `uploads/` folder exists and is **writable**:
```bash
mkdir uploads
chmod 755 uploads   # (Linux/Mac only)
```

### 6. Launch the App
Visit: `http://localhost/flat-booking-website/`

---

## 🔑 Default Login Credentials

### Admin
| Field | Value |
|-------|-------|
| Login URL | `http://localhost/flat-booking-website/login.php` |
| Email | `admin@flatbooks.com` |
| Password | **`password`** |

> ⚠️ **Important:** Change the admin password immediately after first login in production.

### Test Users (from seed_data.sql)

**Password for ALL sample users:** `Test@1234`

#### Sample Owners
| Name | Email | City |
|------|-------|------|
| Rajesh Sharma | rajesh.sharma@gmail.com | Mumbai |
| Priya Mehta | priya.mehta@gmail.com | Pune |
| Suresh Nair | suresh.nair@gmail.com | Bangalore |
| Anita Desai | anita.desai@yahoo.com | Hyderabad |
| Vikram Patel | vikram.patel@gmail.com | Gurgaon |
| Sunita Reddy | sunita.reddy@outlook.com | Chennai |

#### Sample Tenants
| Name | Email |
|------|-------|
| Aashi Gupta | aashi.gupta@gmail.com |
| Rohan Verma | rohan.verma@gmail.com |
| Neha Singh | neha.singh@gmail.com |
| Arjun Malhotra | arjun.malhotra@gmail.com |
| Kavya Krishnan | kavya.krishnan@gmail.com |
| Manish Joshi | manish.joshi@gmail.com |

---

## 👥 User Roles

| Role | Access |
|------|--------|
| **Admin** | Full platform control (users, properties, bookings, approvals) |
| **Owner** | List & manage properties, handle incoming booking requests |
| **User (Tenant)** | Browse & book properties, manage wishlist, download invoices |

---

## 🗃️ Database Schema

### Tables

| Table | Purpose |
|-------|---------|
| `admin` | Administrator accounts |
| `users` | Tenant and owner accounts (role field distinguishes them) |
| `properties` | All property listings with status (pending/approved/rejected) |
| `property_images` | One-to-many images per property |
| `bookings` | Booking requests with status and payment tracking |
| `wishlist` | User-saved properties (unique per user/property pair) |

### Key Relationships
- `properties.owner_id` → `users.id` (CASCADE DELETE)
- `property_images.property_id` → `properties.id` (CASCADE DELETE)
- `bookings.user_id` → `users.id` (CASCADE DELETE)
- `bookings.property_id` → `properties.id` (CASCADE DELETE)
- `wishlist.user_id` → `users.id` (CASCADE DELETE)

---

## 📜 License

This project is built for educational purposes.

---

*Built with ❤️ using PHP, MySQL & Bootstrap 5*
