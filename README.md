# 📚 StudyFlow Productivity (My Organizer)

A smart productivity organizer for **students** and **professionals** built with **PHP**, **MySQL**, and pure **HTML/CSS/JavaScript**.

---

## ✨ Features

| Module | Capabilities |
|--------|-------------|
| **Authentication** | Register, Login, Logout, Session handling, Bcrypt password hashing |
| **Dashboard** | Statistics cards, Recent notes, Upcoming tasks & reminders |
| **Notes** | Create, Edit, Delete, Search |
| **Meeting Notes** | Create records with participants, discussions, action items |
| **Schedules** | Task CRUD, Priority (high/medium/low), Status toggle, Filter tabs |
| **Reminders** | Add reminders, Mark sent/dismissed, Overdue indicators |
| **Profile** | Update name/email, Change password |
| **UI Extras** | Dark/Light mode, Toast notifications, Confirmation dialogs, Responsive sidebar, Empty states, Search bars |

---

## 🛠️ Tech Stack

- **Frontend:** Pure HTML5, CSS3 (Flexbox, Grid, Custom Properties), Vanilla JavaScript
- **Backend:** PHP 7.4+ (MySQLi with prepared statements)
- **Database:** MySQL 5.7+ / MariaDB 10.3+
- **Server:** Apache (XAMPP)

---

## 📂 Folder Structure

```
studyflow/
├── assets/
│   ├── css/
│   │   └── style.css          # Complete design system
│   ├── js/
│   │   └── app.js             # Core JavaScript
│   └── images/
├── auth/
│   ├── register.php           # User registration
│   └── logout.php             # Session destroy
├── config/
│   └── db.php                 # Database connection & helpers
├── database/
│   └── studyflow_db.sql       # Full SQL schema
├── includes/
│   ├── header.php             # Shared header with sidebar
│   └── footer.php             # Shared footer with toasts & modals
├── modules/
│   ├── notes.php              # Notes CRUD
│   ├── meetings.php           # Meeting notes CRUD
│   ├── schedules.php          # Task/schedule CRUD
│   ├── reminders.php          # Reminders management
│   └── profile.php            # User profile & password
├── index.php                  # Login page (landing)
├── dashboard.php              # Main dashboard
└── README.md
```

---

## 🚀 Setup Instructions

### Prerequisites

1. Download and install **[XAMPP](https://www.apachefriends.org/)** (includes Apache, PHP, MySQL/MariaDB).

### Step-by-step

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL**

2. **Copy the project**
   - Copy the entire `studyflow` folder into your XAMPP `htdocs` directory:
     ```
     C:\xampp\htdocs\studyflow
     ```

3. **Create the database**
   - Open your browser and go to: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Click **"New"** on the left sidebar
   - Enter database name: `studyflow_db`
   - Set collation to: `utf8mb4_unicode_ci`
   - Click **Create**

4. **Import the SQL schema**
   - Select the `studyflow_db` database
   - Click the **"Import"** tab
   - Click **"Choose File"** and select: `studyflow/database/studyflow_db.sql`
   - Click **"Go"** to import

5. **Configure database connection** (optional)
   - Open `config/db.php`
   - If your MySQL credentials differ from the defaults (`root` / no password), update them:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'studyflow_db');
     ```

6. **Open the application**
   - Visit: [http://localhost/studyflow/](http://localhost/studyflow/)
   - Register a new account and start organizing!

---

## 🔒 Security Features

- **SQL Injection Prevention** – All queries use MySQLi prepared statements with bound parameters
- **XSS Protection** – All output is escaped with `htmlspecialchars()`
- **Password Hashing** – Bcrypt via `password_hash()` / `password_verify()`
- **Session Security** – Session regeneration on login, secure cookie handling on logout
- **Input Validation** – Server-side validation for all forms

---

## 🎨 Design Highlights

- **Dark/Light mode** toggle with cookie persistence
- **Glassmorphism** login/register cards
- **Gradient accents** and color-coded priority badges
- **Micro-animations** on cards, buttons, and toasts
- **Fully responsive** with mobile sidebar hamburger menu
- **Professional typography** using Google Fonts (Inter)

---

## 📝 License

This project is for educational purposes. Feel free to modify and use it as you like.
