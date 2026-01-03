# PSMZA Inventory System

Simple PHP inventory management system for PSMZA department.

## Features
- Login system
- Add items
- View all items
- Edit items
- Delete items
- Search items

## Installation

1. **Import Database**
   - Open phpMyAdmin
   - Import `database.sql`

2. **Setup Files**
   - Put all files in `htdocs` folder
   - Start Apache and MySQL

3. **Login**
   - Go to: `http://localhost/your-folder/login.php`
   - Username: `admin`
   - Password: `admin123`

## Files
- `config.php` - Database connection
- `login.php` - Login page
- `index.php` - Home page
- `add_inventory.php` - Add items
- `view_inventory.php` - View & delete items
- `edit_inventory.php` - Edit items
- `search_inventory.php` - Search items
- `logout.php` - Logout
- `header.php` - Header
- `style.css` - Styles
- `database.sql` - Database

## Database Tables

**users**
- user_id
- username
- password
- full_name
- created_at

**inventory** (7 fields)
- inventory_id
- item_code
- item_name
- category
- quantity
- unit_price
- location
- last_updated

## Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache Server

---
Lab Task 3 - Web Programming
