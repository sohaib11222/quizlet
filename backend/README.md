# Backend Authentication System

## Setup Instructions

### 1. Database Setup

1. Make sure your MySQL database `quizzlet_clone` exists
2. Run the SQL file to create the users table:
   - Option 1: Import `backend/database/create_users_table.sql` via phpMyAdmin
   - Option 2: Run `backend/database/setup.php` in your browser (http://localhost/quizyall/backend/database/setup.php)

### 2. Default Admin Credentials

After setup, you can login with:
- **Email:** admin@quizyall.com
- **Password:** admin123
- **Role:** admin (redirects to superadmin/admin.php)

### 3. File Structure

```
backend/
├── auth/
│   ├── login.php       - Handles user login
│   ├── signup.php      - Handles user registration
│   └── logout.php      - Handles user logout
├── database/
│   ├── conn.php        - Database connection
│   ├── create_users_table.sql - SQL schema
│   └── setup.php       - Database setup script
└── sessions/
    └── session.php     - Session helper functions
```

### 4. Usage

#### Login
- Form submits to: `backend/auth/login.php`
- Redirects:
  - **Student** → `view/admin/pages/dashboard.php`
  - **Admin** → `view/superadmin/pages/admin.php`

#### Signup
- Form submits to: `backend/auth/signup.php`
- Default role: `student`
- Redirects same as login based on role

#### Session Protection
Add to protected pages:
```php
<?php 
require_once '../../../backend/sessions/session.php';
requireLogin(); // Requires login
requireStudent(); // Requires student role
requireAdmin(); // Requires admin role
?>
```

#### Logout
- Link to: `backend/auth/logout.php`
- Destroys session and redirects to login

### 5. Session Functions

- `isLoggedIn()` - Check if user is logged in
- `isAdmin()` - Check if user is admin
- `isStudent()` - Check if user is student
- `getUserId()` - Get current user ID
- `getUsername()` - Get current username
- `getUserRole()` - Get current user role
- `requireLogin()` - Redirect if not logged in
- `requireAdmin()` - Redirect if not admin
- `requireStudent()` - Redirect if not student

### 6. Database Schema

```sql
users table:
- id (int, primary key, auto increment)
- username (varchar 100, unique)
- email (varchar 100, unique)
- password (varchar 255, hashed)
- role (enum: 'student', 'admin')
- created_at (timestamp)
```

