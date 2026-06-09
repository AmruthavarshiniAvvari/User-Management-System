# User Management System

## Overview

The User Management System is a web-based application developed using PHP, MySQL, JavaScript, Bootstrap, CSS, and HTML. It provides a secure platform for managing users through role-based access control with separate functionalities for administrators and regular users.

The system allows users to create and manage their profiles, while administrators have complete control over user management and profile updates.

---

## Features

### User Features

* User Registration and Login
* Secure Authentication
* Personal Dashboard
* Profile Management
* Profile Picture Upload
* Update Personal Information
* Responsive User Interface

### Admin Features

* Separate Admin Login
* Admin Dashboard
* View All Registered Users
* Edit User Profiles
* Manage User Information
* User Activity Monitoring
* Centralized User Management

---

## Technologies Used

### Frontend

* HTML5
* CSS3
* Bootstrap 5
* JavaScript

### Backend

* PHP

### Database

* MySQL

### Development Environment

* XAMPP

---

## System Architecture

1. Users register and log in to the system.
2. Authentication validates user credentials.
3. Based on role (Admin/User), the appropriate dashboard is displayed.
4. Users can manage their own profiles.
5. Administrators can manage all user accounts and profile information.
6. User data is stored and retrieved from a MySQL database.

---

## Installation

### Prerequisites

* XAMPP
* PHP
* MySQL
* Web Browser

### Setup Steps

1. Clone the repository:

```bash
git clone https://github.com/AmruthavarshiniAvvari/user-Management-System.git
```

2. Move the project folder to:

```text
xampp/htdocs/
```

3. Start Apache and MySQL from the XAMPP Control Panel.

4. Create a database in phpMyAdmin.

5. Import the provided SQL file into the database.

6. Update database credentials in the configuration file:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "user_management";
```

7. Open the application:

```text
http://localhost/TASK3
```

---

## Project Structure

```text
TASK3/
│
├── admin/
├── user/
├── uploads/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── database/
├── config/
├── index.php
└── README.md
```

---


## Author

Amruthavarshini Avvari

## License

This project is developed for educational and learning purposes.
