# Kasir Gabin - Cashier Web Application

## Overview
A mobile-first cashier web application for selling Gabin snacks with various flavors. Built with PHP backend and PostgreSQL database.

## Product Information
- **Product**: Gabin Snacks
- **Price**: Rp 2,000 per item
- **Flavors**: Chocolate, Original, Pandan, Fermented Cassava, Purple Yam

## Project Structure
```
/
├── index.php                 # Main storefront page
├── login.php                 # Admin login page
├── config/
│   └── database.php          # Database connection (PostgreSQL)
├── controllers/
│   ├── AuthController.php    # Authentication logic
│   ├── ProductController.php # Product CRUD operations
│   └── TransactionController.php # Transaction handling
├── models/
│   ├── Product.php           # Product model
│   ├── Transaction.php       # Transaction model
│   └── User.php              # Admin user model
├── views/
│   ├── frontend/
│   │   ├── home.php          # Product listing
│   │   └── checkout.php      # Checkout page
│   └── admin/
│       ├── dashboard.php     # Admin dashboard
│       ├── products.php      # Product management
│       └── transactions.php  # Transaction management
├── assets/
│   ├── css/style.css         # Styling (brown/cream/green/purple theme)
│   └── js/app.js             # Cart functionality
├── api/
│   ├── products.php          # Product API
│   ├── checkout.php          # Checkout API
│   ├── transactions.php      # Transaction API
│   └── logout.php            # Logout handler
└── sql/
    └── database.sql          # Database schema
```

## Tech Stack
- **Backend**: PHP 8.2
- **Database**: PostgreSQL (Replit built-in)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Design**: Mobile-first, Poppins font

## Features
### Customer Features
- Browse products with search and filter
- Interactive shopping cart
- Checkout with buyer info
- Multiple payment methods (Cash, Transfer, QRIS)

### Admin Features
- Dashboard with today's revenue/transactions
- Product management (CRUD)
- Transaction management (view/cancel)
- Low stock alerts (< 10 items)
- Best-selling products display

## Default Admin Credentials
- **Username**: admin
- **Password**: admin123

## Security
- CSRF protection
- Password hashing (bcrypt)
- PDO prepared statements
- Input sanitization

## Recent Changes
- Initial project setup (December 2025)
- Created database schema with PostgreSQL
- Implemented MVC architecture
- Added mobile-first responsive design
