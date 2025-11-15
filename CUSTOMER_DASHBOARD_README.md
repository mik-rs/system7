# Customer Dashboard Implementation

## Overview
Complete customer dashboard with Profile and Orders functionality. Orders are saved to the database when checkout is completed.

## Features Implemented

### 1. Customer Dashboard (customer_dashboard.php)
- **Profile Section**: Manage personal information
- **Orders Section**: View order history with details
- Clean, modern UI with sidebar navigation
- Only accessible to logged-in customers

### 2. Database Integration
- Orders saved to MySQL database on checkout
- Order items stored with details (product, price, quantity)
- Order status tracking (pending, processing, delivered, cancelled)

### 3. Navigation Updates
- Profile icon added to all pages (home, about us, products)
- Profile icon visible only for logged-in users
- Links directly to customer_dashboard.php

### 4. Checkout System
- Checkout button processes order
- Saves to database via `checkout_handler.php`
- Shows success modal with order number
- Clears cart after successful checkout
- Provides link to view orders

## Database Schema

### Orders Table
```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    user_email VARCHAR(255) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Order Items Table
```sql
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
```

## Files Created

### PHP Files
1. **customer_dashboard.php** - Main customer dashboard page
2. **checkout_handler.php** - Processes checkout and saves orders
3. **get_orders.php** - Retrieves user's order history
4. **db_connection.php** - Database connection configuration
5. **create_orders_table.sql** - SQL script to create tables

### CSS Files
1. **css/customer_dashboard.css** - Dashboard styles

### JavaScript Files
1. **js/customer_dashboard.js** - Dashboard functionality

## Setup Instructions

### 1. Create Database Tables
Run the SQL script to create the necessary tables:
```bash
mysql -u root -p bluelife_db < create_orders_table.sql
```

Or execute manually in phpMyAdmin:
- Open phpMyAdmin
- Select your database (bluelife_db)
- Go to SQL tab
- Copy and paste content from `create_orders_table.sql`
- Click "Go"

### 2. Configure Database Connection
Update `db_connection.php` if needed:
```php
$host = 'localhost';
$dbname = 'bluelife_db';  // Your database name
$username = 'root';        // Your MySQL username
$password = '';            // Your MySQL password
```

### 3. Ensure User Table Exists
Make sure your `users` table has these required fields:
- `id` (INT, PRIMARY KEY)
- `email` (VARCHAR)
- Any other user fields

## User Flow

### For Customers:
1. **Log in** to the system
2. **Browse products** on the products page
3. **Add items** to cart (with quantity selection)
4. **View cart** by clicking cart icon
5. **Click checkout** to place order
6. **Order is saved** to database
7. **Success modal** shows order number
8. **View orders** in customer dashboard
9. **Manage profile** information

### Navigation Flow:
```
Home/About Us/Products Page (Logged In)
    ↓
[Profile Icon] Click → Customer Dashboard
    ↓
Customer Dashboard
    ├── Profile Section (Edit personal info)
    └── Orders Section (View order history)
```

### Checkout Flow:
```
Cart Modal
    ↓
Click "Checkout" Button
    ↓
checkout_handler.php
    ├── Check if user logged in
    ├── Calculate total
    ├── Generate order number
    ├── Insert into orders table
    ├── Insert items into order_items table
    └── Clear cart
    ↓
Success Modal
    ├── Show order number
    └── Link to "View Orders"
    ↓
Customer Dashboard → Orders Section
```

## Features

### Profile Section
- View email and user ID
- Edit first name and last name
- Add phone number
- Add delivery address
- Save changes (currently saves to localStorage)

### Orders Section
- View all orders
- See order number
- Check order status (color-coded badges)
- View order items with quantities
- See total amount
- View order date

### Order Status Colors
- **Pending**: Yellow/Amber
- **Processing**: Blue
- **Delivered**: Green
- **Cancelled**: Red

## API Endpoints

### checkout_handler.php
- **Method**: POST
- **Purpose**: Process checkout and save order
- **Returns**: 
  ```json
  {
    "success": true,
    "message": "Order placed successfully!",
    "order_number": "ORD-20241111-ABC123",
    "order_id": 1
  }
  ```

### get_orders.php
- **Method**: GET/POST
- **Purpose**: Retrieve user's orders
- **Returns**:
  ```json
  {
    "success": true,
    "orders": [
      {
        "id": 1,
        "order_number": "ORD-20241111-ABC123",
        "total_amount": "100.00",
        "status": "pending",
        "created_at": "2024-11-11 20:00:00",
        "items": [
          {
            "product_name": "SLIM BOTTLE",
            "product_price": "30.00",
            "quantity": 2,
            "subtotal": "60.00"
          }
        ]
      }
    ]
  }
  ```

## Testing

### Test Checkout:
1. Log in to your account
2. Add products to cart
3. Open cart modal
4. Click "Checkout"
5. Verify success modal appears
6. Check order number is displayed
7. Click "View Orders" button
8. Verify order appears in Orders section

### Test Database:
```sql
-- Check orders table
SELECT * FROM orders ORDER BY created_at DESC;

-- Check order items
SELECT oi.*, o.order_number 
FROM order_items oi 
JOIN orders o ON oi.order_id = o.id 
ORDER BY oi.created_at DESC;
```

### Test Profile Icon:
1. Log out → Profile icon should NOT appear
2. Log in → Profile icon should appear
3. Click profile icon → Should go to customer_dashboard.php
4. Test on all pages (home, about us, products)

## Security Features

1. **Login Required**: All customer features require authentication
2. **Session-Based**: Uses PHP sessions for security
3. **User Isolation**: Users can only see their own orders
4. **SQL Injection Protection**: Uses prepared statements
5. **Transaction Support**: Database transactions for order creation

## Responsive Design

- Mobile-friendly layout
- Sidebar collapses on small screens
- Grid layouts adapt to screen size
- Touch-friendly buttons and controls

## Future Enhancements

1. **Order Tracking**: Live order status updates
2. **Order Cancellation**: Allow users to cancel pending orders
3. **Reorder**: Quick reorder from order history
4. **Email Notifications**: Send order confirmations
5. **Payment Integration**: Add payment gateway
6. **Delivery Tracking**: Real-time delivery status
7. **Profile Photo Upload**: Allow profile picture uploads
8. **Address Book**: Multiple delivery addresses
9. **Order Search/Filter**: Search orders by date, status, etc.
10. **Export Orders**: Download order history as PDF

## Troubleshooting

### Orders Not Saving
- Check database connection in `db_connection.php`
- Verify tables exist: Run `create_orders_table.sql`
- Check browser console for errors
- Verify `user_id` exists in session

### Profile Icon Not Showing
- Check if user is logged in: `$_SESSION['loggedin']` should be true
- Verify session variables are set
- Clear browser cache

### Orders Not Loading
- Check `get_orders.php` for errors
- Verify user_id in session
- Check database connection
- Look at network tab in browser dev tools

## Notes

- Order number format: `ORD-YYYYMMDD-RANDOM6`
- Cart clears automatically after successful checkout
- Profile data currently saves to localStorage (can be upgraded to database)
- All prices displayed in Philippine Peso (₱)
- Timestamps use server timezone

## Support

For issues or questions:
1. Check browser console for JavaScript errors
2. Check PHP error logs
3. Verify database tables exist
4. Ensure all files are in correct locations
5. Check file permissions
