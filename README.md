# User Management System

A secure and responsive **User Management System** built using **PHP, MySQL, HTML, CSS, and JavaScript**. This project provides user authentication, profile management, role-based access control, CRUD operations, profile picture upload, and weather information using a public API.

## Features

- User Registration
- User Login & Logout
- Secure Password Hashing
- Session Management
- Role-Based Access Control (Admin/User)
- Admin Dashboard
- User Profile Management
- Profile Picture Upload
- CRUD Operations (Create, Read, Update, Delete)
- Form Validation (Client-side & Server-side)
- Weather Information API Integration
- Responsive User Interface

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP
- Weather API (wttr.in)

## Project Structure

```
user_auth/
│── dashboard.php
│── db.php
│── delete_user.php
│── edit_user.php
│── login.php
│── logout.php
│── manage_users.php
│── profile.php
│── register.php
│── weather.php
│── style.css
│── README.md
│── uploads/
│     └── default.png
```

## Database

Create a MySQL database and import the required table.

### Users Table

| Column | Type |
|---------|------|
| id | INT (Primary Key, Auto Increment) |
| name | VARCHAR(100) |
| email | VARCHAR(100) |
| phone | VARCHAR(20) |
| password | VARCHAR(255) |
| role | VARCHAR(20) |
| profile_pic | VARCHAR(255) |

## Installation

1. Install **XAMPP**.
2. Copy the project folder into:

```
C:\xampp\htdocs\
```

3. Start **Apache** and **MySQL**.
4. Open **phpMyAdmin**.
5. Create a database (e.g., `user_auth`).
6. Create the `users` table with the required columns.
7. Update your database credentials in `db.php`.
8. Open your browser and visit:

```
http://localhost/user_auth/
```

## Default Roles

- **Admin**
  - Manage all users
  - Edit users
  - Delete users
  - Access Admin Dashboard

- **User**
  - Login
  - Update profile
  - Upload profile picture
  - View weather information

## Security Features

- Password hashing using `password_hash()`
- Password verification using `password_verify()`
- Session-based authentication
- Role-based authorization
- Prepared statements to prevent SQL Injection
- Client-side and server-side input validation

## Weather API

The application integrates with the free **wttr.in** API to display current weather information based on the city entered by the user.

## Screenshots

Add screenshots of:

- Login Page
- Registration Page
- Dashboard
- Manage Users
- Profile Page
- Weather Page

## Future Enhancements

- Forgot Password
- Email Verification
- Two-Factor Authentication (2FA)
- User Search and Pagination
- Dark Mode
- Activity Logs
- Dashboard Analytics

## Author

**Vukanti Surya Prakash Reddy**

B.Tech – Computer Science & Engineering (AI & ML)

Mallareddy College of Engineering and Technology

## License

This project is created for educational and internship learning purposes.
