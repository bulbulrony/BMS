# Project Submission Summary — Banking Management System (BMS)

- **Student Name:** Md. Bulbul Hasan
- **Student ID:** `093241510003`
- **Project Title:** Banking Management System (BMS)
- **Technology Stack:** PHP 8.2+ (Laravel), HTML5, CSS3, Bootstrap 5, JavaScript, MySQL
- **GitHub Repository Link:** https://github.com/Sakif-0713/bms-banking-management-system
- **Live Hosted Link:** `<SET_NEW_LIVE_URL>`
- **SQL Database File:** `banking_management_system-v2.sql` (uncompressed, self-contained)

## 1. Demo Login Credentials (For Evaluation)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@bms-demo.com` | `password123` |
| **Bank Staff / Officer** | `staff@bms-demo.com` | `password123` |
| **Customer** | `arifur@example.com` | `password123` |

## 2. Local Setup & Database Execution (XAMPP / MySQL)
1. Start **Apache** and **MySQL** services in XAMPP (or your local MySQL/MariaDB server).
2. Open phpMyAdmin (`http://localhost/phpmyadmin`), go to the **Import** tab, select `banking_management_system-v2.sql`, and click **Go**.
3. The SQL script automatically creates the `banking_management_system` database, sets up all 5 relational tables (`users`, `customers`, `accounts`, `transactions`, `audit_logs`), and populates sample records.
4. To run the web application locally from GitHub:
   ```bash
   git clone https://github.com/Sakif-0713/bms-banking-management-system.git
   cd bms-banking-management-system
   cp .env.example .env
   # Ensure DB_DATABASE=banking_management_system in .env
   composer install
   php artisan key:generate
   php artisan serve
   ```
   Open `http://127.0.0.1:8000`.
