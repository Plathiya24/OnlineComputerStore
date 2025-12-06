# TechStore - HTML/CSS/JavaScript/PHP/MySQL Version

This is a conversion of the React-based TechStore application to traditional web technologies.

## Installation Instructions

### 1. Database Setup

1. Create a MySQL database:
```sql
CREATE DATABASE techstore;
```

2. Import the database schema:
```bash
mysql -u root -p techstore < database.sql
```

Or run the SQL commands directly in phpMyAdmin or your MySQL client.

### 2. Configuration

1. Edit `config.php` and update the database credentials:
```php
$host = 'localhost';
$dbname = 'techstore';
$username = 'root';  // Change this
$password = '';      // Change this
```

### 3. Server Setup

Place all files in your web server's document root (e.g., `htdocs` for XAMPP, `www` for WAMP).

### 4. Access the Application

- Open your browser and navigate to: `http://localhost/`
- Default admin credentials (created by database.sql):
  - Email: `admin@techstore.com`
  - Password: `password`

## File Structure

```
Online Computer Store/
├── config.php              # Database configuration
├── database.sql            # Database schema and sample data
├── index.php              # Home page
├── products.php           # Products listing
├── product.php            # Single product view
├── cart.php               # Shopping cart
├── checkout.php           # Checkout page
├── checkout_success.php   # Order confirmation
├── orders.php             # Order history
├── login.php              # Login page
├── register.php           # Registration page
├── admin.php              # Admin dashboard
├── css/
│   └── styles.css         # Main stylesheet
├── js/
│   └── main.js            # JavaScript functions
├── php/
│   ├── logout.php         # Logout handler
│   ├── add_to_cart.php    # Add to cart API
│   ├── update_cart.php    # Update cart API
│   ├── remove_cart_item.php # Remove cart item API
│   └── delete_product.php # Delete product API
└── includes/
    ├── header.php         # Common header
    └── footer.php         # Common footer
```

## Features

- User authentication (login/register)
- Product browsing with search and filtering
- Shopping cart functionality
- Checkout process
- Order history
- Admin dashboard for product and order management
- Responsive design

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PDO extension enabled

## Security Notes

- Passwords are hashed using PHP's `password_hash()`
- SQL injection protection using prepared statements
- Session-based authentication
- Admin access control

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
