# Sweet Desserts Shop - Laravel Application

A Laravel-style dessert shop application converted from vanilla PHP, featuring session-based shopping cart functionality.

## Features

- ✅ Product listing with prices
- ✅ Add items to cart with quantities
- ✅ View and modify cart contents
- ✅ Remove individual items
- ✅ Calculate total price
- ✅ Checkout simulation
- ✅ Session-based cart persistence
- ✅ Laravel-inspired MVC architecture

## Project Structure

```
dessert-shop-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── ProductController.php    # Handles product listing & cart additions
│   │   └── CartController.php       # Manages cart operations
│   └── Models/
│       └── Product.php              # Product data model
├── resources/views/
│   ├── layouts/
│   │   └── app.php                  # Main layout template
│   ├── products/
│   │   └── index.php                # Product listing view
│   └── cart/
│       └── index.php                # Shopping cart view
├── routes/
│   └── web.php                      # Application routes
├── public/
│   ├── index.php                    # Application entry point
│   └── css/
│       └── style.css                # Styling
├── bootstrap.php                    # Application bootstrap
├── composer.json                    # Dependencies (for reference)
└── README.md                        # This file
```

## Requirements

- PHP 8.1 or higher
- Web server (Apache/Nginx) or PHP built-in server

## Setup Instructions

### 1. Navigate to the project directory
```bash
cd /home/axogm/Documents/Web\ Program/activityweek6/dessert-shop-laravel
```

### 2. Start the development server
```bash
php -S localhost:8000 -t public
```

### 3. Access the application
Open your browser and visit:
- **Main Shop**: http://localhost:8000
- **Cart**: http://localhost:8000/cart

## How to Use

### 1. Browse Products
- Visit the main page to see available desserts
- Each product shows name and price in RM

### 2. Add to Cart
- Select quantity using the number input
- Click "Add to Cart" button
- Success message will confirm addition

### 3. View Cart
- Click "View Cart" link from products page
- See all items with quantities and subtotals

### 4. Modify Cart
- Change quantities directly in cart
- Click "Update Cart" to apply changes
- Click "Remove" to delete specific items

### 5. Checkout
- Review total price at bottom of cart
- Click "Checkout" button for purchase simulation

## Available Routes

- `GET /` - Product listing (home page)
- `POST /` - Add item to cart
- `GET /cart` - View shopping cart
- `POST /cart` - Update cart quantities or remove items

## Technical Details

### Architecture
- **MVC Pattern**: Controllers handle logic, Models manage data, Views render HTML
- **Session Management**: Cart data persisted using PHP sessions
- **Simple Routing**: Basic URL parsing and controller dispatch
- **Template System**: PHP-based views with layout inheritance

### Key Components

**ProductController**
- Lists all available desserts
- Handles adding items to cart
- Manages session initialization

**CartController**
- Displays cart contents
- Updates item quantities
- Removes items from cart
- Calculates total prices

**Product Model**
- Static dessert data storage
- Price lookup functionality
- Collection-style data access

## Development

### Adding New Products
Edit the `$desserts` array in `/app/Models/Product.php`:

```php
protected static $desserts = [
    "New Dessert" => 15,  // Add new items here
    // ... existing items
];
```

### Customizing Styles
Edit `/public/css/style.css` for visual changes.

### Adding Features
- Create new controllers in `/app/Http/Controllers/`
- Add routes in `/routes/web.php`
- Create views in `/resources/views/`

## Troubleshooting

**Cart not working?**
- Ensure sessions are enabled in PHP configuration
- Check file permissions for session storage

**CSS not loading?**
- Verify `/public/css/style.css` exists
- Check web server configuration for static file serving

**404 errors?**
- Ensure you're using the correct URLs
- Check that web server is pointing to `/public` directory