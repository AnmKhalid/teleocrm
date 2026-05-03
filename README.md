# TeleoCRM — Telecom Customer Management System

A PHP + MySQL CRM system for telecom companies with separate Admin and Customer portals.

---

## What It Does

**Admin Portal:**
- Login with role-based access
- Dashboard with live stats (customers, revenue, complaints, bills)
- Add, edit, delete customers with full details (CNIC, package, balance, city)
- Manage packages (prepaid/postpaid, data, calls, SMS)
- View and respond to customer complaints
- Manage billing records, mark bills as paid

**Customer Portal:**
- Secure login
- Dashboard with account summary, balance, unpaid bills
- View current package details
- Submit complaints with category and priority
- View complaint status and admin responses
- Full billing history

---

## Tech Stack

- PHP 8.x
- MySQL
- Bootstrap 5.3
- Bootstrap Icons
- XAMPP (local server)

---

## Setup (XAMPP)

### Step 1 — Copy files
Copy the `teleocrm` folder into:
```
C:\xampp\htdocs\teleocrm
```

### Step 2 — Import database
1. Open XAMPP and start **Apache** and **MySQL**
2. Go to `http://localhost/phpmyadmin`
3. Click **New** → create database named `teleocrm`
4. Click **Import** → select `teleocrm/database.sql` → click Go

### Step 3 — Open the app
```
http://localhost/teleocrm
```

---

## Default Login Credentials

| Portal | Username/Email | Password |
|---|---|---|
| Admin | admin | password |
| Customer | ali@example.com | password |

---

## Project Structure

```
teleocrm/
├── index.php                   # Redirects to customer login
├── database.sql                # Full database schema + seed data
├── includes/
│   ├── db.php                  # Database connection + config
│   └── functions.php           # Shared helper functions
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── customers.php
│   ├── add_customer.php
│   ├── packages.php
│   ├── complaints.php
│   ├── view_complaint.php
│   ├── billing.php
│   ├── header.php
│   ├── footer.php
│   └── logout.php
└── customer/
    ├── login.php
    ├── dashboard.php
    ├── my_package.php
    ├── complaints.php
    ├── billing.php
    ├── header.php
    └── logout.php
```

---

## Resume Bullet Point

> "Built a full-stack PHP/MySQL CRM system for telecom customer management with dual portals (admin + customer), complaint tracking, billing management, and package administration."

---

## License
MIT
