# appdev2

Simple PHP + MySQL student management app (CRUD) with search, pagination, and basic security hardening.

## Features

- Create students
- Read/list students
- Update students
- Delete students (POST + CSRF protected)
- Search by name, email, or course
- Pagination on student list
- Flash messages for success/error feedback
- Server-side validation for student fields
- Output escaping to reduce XSS risk

## Security Improvements Included

- Centralized security helpers in `bootstrap.php`
- CSRF token generation and verification for write actions
- POST-only delete endpoint
- Input validation and integer ID checks
- Security headers:
  - `X-Frame-Options: DENY`
  - `X-Content-Type-Options: nosniff`
  - `Referrer-Policy: strict-origin-when-cross-origin`
- Safer DB error handling (logs internal details, shows generic message to users)

## Requirements

- PHP 8.0+
- MySQL 5.7+ or MariaDB equivalent
- PDO MySQL extension enabled

## Database Setup

1. Create a database:

```sql
CREATE DATABASE school_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Create the `students` table:

```sql
USE school_db;

CREATE TABLE students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  course VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_students_name (name),
  INDEX idx_students_email (email),
  INDEX idx_students_course (course)
);
```

## Configuration

`db.php` supports environment variables and falls back to local defaults:

- `DB_HOST` (default: `localhost`)
- `DB_NAME` (default: `school_db`)
- `DB_USER` (default: `root`)
- `DB_PASS` (default: empty)

Example (PowerShell, current session):

```powershell
$env:DB_HOST = "localhost"
$env:DB_NAME = "school_db"
$env:DB_USER = "root"
$env:DB_PASS = "your_password"
```

## Run Locally

From the project folder:

```bash
php -S localhost:8000
```

Open:

- `http://localhost:8000/index.php`

## Project Files

- `index.php` - student list, search, pagination
- `create.php` - add student
- `edit.php` - update student
- `delete.php` - delete student (POST only)
- `bootstrap.php` - shared helpers (security, csrf, validation, flash)
- `db.php` - database connection
