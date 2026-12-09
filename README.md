# Banking Management System (BMS)

**Author:** Md. Bulbul Hasan (Student ID: `093241510003`)  
**Stack:** PHP 8.2+ (Laravel), HTML5, CSS3, Bootstrap 5, JavaScript, MySQL  
**GitHub Repository:**  [https://github.com/bulbulrony/bulbul-itm428](https://github.com/bulbulrony/bulbul-itm428)  
**Live Hosted URL:** https://bulbul-itm428.lovestoblog.com/  
**SQL Database Export:** [`banking_management_system-v2.sql`](./banking_management_system-v2.sql) (uncompressed, self-contained)

---

## Overview

A sleek, minimalistic, role-based **Banking Management System (BMS)** built with Laravel and Bootstrap 5. It supports three distinct roles with strict middleware authorization, ACID-compliant `DB::transaction` balance mutations with row-level locking, and comprehensive `audit_logs` tracking.

### Core Database Tables (`banking_management_system`)
1. `users` — Authentication & role assignment (`admin`, `staff`, `customer`)
2. `customers` — Customer profiles, KYC status, NID, contact metadata
3. `accounts` — Bank accounts (`savings`, `checking`, `fixed_deposit`), balances, statuses
4. `transactions` — Deposits, withdrawals, internal transfers with `balance_before` / `balance_after`
5. `audit_logs` — Actor, action, target entity, IP address, JSON metadata, timestamps

---

## Demo Login Credentials (Evaluation)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@bms-demo.com` | `password123` |
| **Bank Staff / Officer** | `staff@bms-demo.com` | `password123` |
| **Customer** | `arifur@example.com` | `password123` |

---

## Local Setup (XAMPP / MySQL)

1. **Start Services:** Start **Apache** and **MySQL** in XAMPP (or your local MySQL/MariaDB server).
2. **Import Database (Option A — Standalone SQL):**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`), select **Import**, choose `banking_management_system-v2.sql`, and click **Go**.
   - Or via CLI:
     ```bash
     mysql -u root < banking_management_system-v2.sql
     ```
3. **Configure Environment:**
   ```bash
   git clone https://github.com/bulbulrony/bulbul-itm428.git
   cd bms-banking-management-system
   cp .env.example .env
   ```
   Ensure `.env` has:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=banking_management_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Install Dependencies & Launch:**
   ```bash
   composer install
   php artisan key:generate
   # If you did NOT import the SQL file manually, run:
   # php artisan migrate --seed
   php artisan serve
   ```
5. Open `http://127.0.0.1:8000` in your browser.

---

## Live Hosting Deployment

# Live Link: `https://bulbul-itm428.lovestoblog.com/`

See [`DEPLOYMENT.md`](./DEPLOYMENT.md) for the complete shared-hosting / InfinityFree upload, `.env` production settings (`APP_DEBUG=false`), `.htaccess` routing, and phpMyAdmin import checklist.
