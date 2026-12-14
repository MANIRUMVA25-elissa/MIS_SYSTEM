MIS_SYSTEM PRO
==============

Installation
------------
1. Extract this ZIP.
2. Copy the MIS_SYSTEM folder into C:\xampp\htdocs\
   The final path should be C:\xampp\htdocs\MIS_SYSTEM\
3. Start Apache and MySQL in XAMPP.
4. Open http://localhost/phpmyadmin
5. Select the Import tab and import database/setup.sql.
   IMPORTANT: The database name is exactly `mis-system_db`.
   The SQL uses CREATE TABLE IF NOT EXISTS and does not drop existing tables.
6. Open http://localhost/MIS_SYSTEM/auth/login.php

Database connection defaults:
Host: localhost
User: root
Password: (blank)
Database: mis-system_db

Administrator:
- If your existing users table already has an active admin, use that account.
- If no user exists, open http://localhost/MIS_SYSTEM/auth/setup_admin.php
- setup_admin.php closes itself after the first account is created.

Security notes:
- Change the default XAMPP database password if you configure one, then update config/database.php.
- Remove auth/reset_admin.php after using it.
- This is a local development project. Before public hosting, configure HTTPS,
  production database credentials, backups, and server-level protections.

The project includes Students, Teachers, Courses, Classes, Attendance,
Reports, Profile Settings, password changes, authentication, CSRF protection,
and a responsive Modern White / Royal Blue interface.

No existing database tables are dropped by the setup script.
