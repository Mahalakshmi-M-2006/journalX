# 📖 JournalX

JournalX is a secure personal journal application built using PHP and MySQL. It allows users to register, log in, verify their identity using Email OTP authentication, and maintain private journal entries.

## 🚀 Features

- User Registration
- User Login
- Email OTP Verification
- 5-Minute OTP Timer
- Secure Session Management
- Dashboard
- Create Journal Entries
- View Journal Entries
- Logout System

## 🛠 Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- PHPMailer
- XAMPP

## 📂 Project Structure

JournalX/
│
├── register.php
├── save_user.php
├── login.php
├── Login_API.php
├── send_otp.php
├── verify_otp.php
├── dashboard.php
├── add_entry.php
├── view_entries.php
├── logout.php
├── DBConfig.php
└── src/

## 🗄 Database

### users

| Column | Type |
|--------|------|
| id | INT |
| fullname | VARCHAR |
| email | VARCHAR |
| username | VARCHAR |
| password | VARCHAR |

### journal_entries

| Column | Type |
|--------|------|
| id | INT |
| user_id | INT |
| title | VARCHAR |
| mood | VARCHAR |
| content | TEXT |
| created_at | DATETIME |

## 🔐 Authentication Flow

Register
↓
Login
↓
Email OTP Verification
↓
Dashboard
↓
Journal Management

## ⚙ Installation

1. Copy the project into:
   ```
   C:\xampp\htdocs\JournalX
   ```

2. Start Apache and MySQL in XAMPP.

3. Create the database:
   ```
   journal_db
   ```

4. Import the required tables.

5. Configure database settings in:
   ```
   DBConfig.php
   ```

6. Configure your Gmail App Password in:
   ```
   send_otp.php
   ```

7. Open:
   ```
   http://localhost/JournalX
   ```

## 📧 OTP System

OTP verification is implemented using PHPMailer and Gmail SMTP.

## 🔒 Security Features

- Session-based authentication
- Email OTP verification
- OTP expiration timer
- Protected dashboard access

## 👨‍💻 Author

Developed by MAHALAKSHMI.M.

## 📜 License

This project is for educational purposes.
