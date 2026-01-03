# KidZania Sales Management System

A complete PHP-based web application for managing KidZania ticket sales with database integration, user authentication, and CRUD operations.

## Features

- **User Authentication**: Secure login system with session management
- **Sales Management**: Add, view, edit, delete, and search sales records
- **Price Calculator**: Automatic price calculation based on ticket type and quantity
- **Database Integration**: MySQL database for storing users and sales data
- **Input Validation**: Form validation for all user inputs
- **Responsive Design**: Clean and user-friendly interface

## Ticket Prices

- Toddler (2-3 years): RM 50.00
- Child (4-17 years) - Weekday: RM 85.00
- Child (4-17 years) - Weekend: RM 95.00
- Adult (18+ years): RM 50.00
- Senior (60+ years): RM 40.00

## Installation

### 1. Database Setup

Import the database schema:

```bash
mysql -u root -p < database.sql
```

Or manually create the database using phpMyAdmin or MySQL command line.

### 2. Configuration

Edit `config.php` if needed to match your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kidzania_db');
```

### 3. Deploy Files

Copy all PHP files to your web server directory:
- For XAMPP: `C:\xampp\htdocs\kidzania\`
- For WAMP: `C:\wamp\www\kidzania\`
- For Linux: `/var/www/html/kidzania/`

### 4. Access the Application

Open your browser and navigate to:
```
http://localhost/kidzania/login.php
```

## Default Login Credentials

- **Username**: admin
- **Password**: admin123

OR

- **Username**: staff1
- **Password**: admin123

## File Structure

```
kidzania/
├── config.php          # Database configuration
├── database.sql        # Database schema
├── login.php          # Login page
├── dashboard.php      # Main dashboard
├── sales_form.php     # Add new sale
├── view_sales.php     # View all sales
├── edit_sale.php      # Edit existing sale
├── logout.php         # Logout handler
└── README.md          # Documentation
```

## Programming Techniques Used

- **Arrays**: Ticket prices stored in associative arrays
- **Loops**: foreach loops for displaying data
- **Selection**: if-else statements for validation and logic
- **Functions**: Custom functions for database connection
- **Input Validation**: Server-side validation for all forms
- **Form Handling**: POST method for form submissions
- **Session Management**: User authentication and tracking
- **Database Handling**: CRUD operations with prepared statements

## Security Features

- Password hashing using `password_verify()`
- Prepared statements to prevent SQL injection
- Session-based authentication
- Input sanitization with `htmlspecialchars()`
- CSRF protection through session validation

## Usage

1. **Login**: Use credentials to access the system
2. **Dashboard**: View welcome screen with user info
3. **New Sale**: Record ticket sales with automatic price calculation
4. **View Sales**: See all sales records in a table
5. **Search**: Find sales by customer name, ticket type, or payment method
6. **Edit**: Modify existing sales records
7. **Delete**: Remove sales records with confirmation
8. **Logout**: End session securely

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mysqli extension enabled

## Web Hosting Deployment

To deploy on web hosting:

1. Export database using phpMyAdmin
2. Upload all PHP files via FTP/cPanel File Manager
3. Import database on hosting MySQL
4. Update `config.php` with hosting database credentials
5. Set proper file permissions (644 for files, 755 for directories)

## Support

For issues or questions, refer to the case study documentation or contact your instructor.

## License

This project is created for educational purposes as part of DFP50193 Web Programming course.
