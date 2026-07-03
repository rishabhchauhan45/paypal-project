# PHP AJAX Inventory & Order Management System

A production-quality Inventory and Order Management System built with Core PHP 8, MySQL, AJAX, and Bootstrap 5. It features complete CRUD operations without page reloads and a fully integrated PayPal Sandbox checkout flow.

## Features
- **Secure Authentication**: PDO Prepared Statements, Password Hashing, CSRF protection.
- **Dashboard**: Real-time statistics and recent transactions.
- **Products Management**: Full AJAX CRUD with image upload and pagination.
- **Customers Management**: Full AJAX CRUD with validation.
- **Order Creation**: Dynamic cart system with automatic tax and total calculations.
- **PayPal Integration**: Secure checkout using PayPal REST API (v2).
- **Invoicing**: Printable invoice generation for completed orders.

## Installation Guide

### Prerequisites
- PHP 8.x
- MySQL / MariaDB
- Composer (for loading environment variables)
- XAMPP/WAMP/LAMP stack

### Steps

1. **Clone or Extract the Project**
   Place the project folder in your `htdocs` (XAMPP) or `www` (WAMP) directory.

2. **Database Setup**
   - Open phpMyAdmin.
   - Create a new database named `inventory_order_management`.
   - Import the `database/schema.sql` file. This will create all tables and insert sample data.

3. **Install Dependencies**
   Open your terminal in the project directory and run:
   ```bash
   composer install
   ```

4. **Environment Configuration**
   - Copy `.env.example` to a new file named `.env`.
   - Update the database credentials if necessary.
   - **Important**: Add your PayPal Sandbox Client ID and Secret to the `.env` file.

5. **PayPal Sandbox Setup**
   - Go to [PayPal Developer Dashboard](https://developer.paypal.com/).
   - Log in and navigate to **Apps & Credentials**.
   - Create a new App (Sandbox).
   - Copy the **Client ID** and **Secret** and paste them into your `.env` file.
   - Create a Sandbox Buyer Account under **Testing > Sandbox Accounts** to use for test purchases.

6. **Run the Application**
   - Access the project via your local server (e.g., `http://localhost/Ai%20paypal/`).
   - Alternatively, use PHP's built-in server:
     ```bash
     php -S localhost:8000
     ```

## Sample Credentials
- **Email**: `admin@example.com`
- **Password**: `password123`
