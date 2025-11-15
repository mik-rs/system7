# Stock Management System - Setup Instructions

## Overview
A complete stock management system has been added for staff and admin users to track inventory, manage stock levels, and handle restocking operations.

## Features
- ✅ Real-time stock monitoring
- ✅ Add stock functionality
- ✅ Remove stock functionality (deducts from added stock first)
- ✅ Low stock alerts
- ✅ Stock statistics dashboard
- ✅ Filter by stock status (All, Low Stock, New Stock)
- ✅ Track last restocked date
- ✅ Beautiful, responsive UI

## Setup Steps

### 1. Create the Database Table
Run the SQL file to create the stocks table:

```sql
-- Run this file: sql/create_stocks_table.sql
```

Or execute directly in phpMyAdmin:
1. Open phpMyAdmin
2. Select your database (e.g., `system`)
3. Click on "SQL" tab
4. Copy and paste the contents of `sql/create_stocks_table.sql`
5. Click "Go"

### 2. Verify Files Created
The following files have been created:

**SQL:**
- `sql/create_stocks_table.sql` - Database table schema

**PHP Backend:**
- `get_stocks.php` - Fetch all stocks and statistics
- `add_stock.php` - Add stock to inventory
- `remove_stock.php` - Remove stock from inventory
- `stock.php` - Stock management page

**Frontend:**
- `css/stock.css` - Stock page styles
- `js/stock.js` - Stock management JavaScript

**Updated Files:**
- `dashboard.php` - Added Stock menu item
- `order.php` - Added Stock menu item
- `sales-report.php` - Added Stock menu item
- `staff_management.php` - Added Stock menu item
- `customer_account_management.php` - Added Stock menu item
- `profile1.php` - Added Stock menu item
- `profile2.php` - Added Stock menu item

### 3. Access the Stock Management Page
1. Login as **staff** or **admin**
2. Click on **Stock** in the sidebar menu
3. You will see the stock management interface

## How to Use

### View Stocks
- Navigate to Stock page from the sidebar
- View statistics at the top:
  - **Total Items**: Sum of all stock quantities
  - **Total Orders**: Total number of orders processed
  - **Low Stock Alert**: Number of items below threshold
  - **New Stock**: Number of items with recently added stock

### Add Stock
1. Click the **+ Add** button next to a product
2. Enter the quantity to add
3. Click **Add Stock**
4. Stock will be added to both current stock and added stock

### Remove Stock
1. Click the **−** (minus) button next to a product
2. Enter the quantity to remove
3. Click **Remove Stock**
4. Stock will be removed from current stock
5. Added stock will be deducted first, then regular stock

### Filter Stocks
Use the filter dropdown to view:
- **All Items**: Show all products
- **Low Stock**: Show only items at or below threshold
- **New Stock**: Show only items with recently added stock

## Database Schema

### `stocks` Table
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT(11) | Primary key |
| `product_name` | VARCHAR(255) | Product name |
| `unit_size` | VARCHAR(50) | Unit size (e.g., 350ml, 1L) |
| `current_stock` | INT(11) | Current stock quantity |
| `added_stock` | INT(11) | Recently added stock |
| `last_restocked` | DATETIME | Last restock date |
| `total_orders` | INT(11) | Total orders for this product |
| `low_stock_threshold` | INT(11) | Alert threshold (default: 10) |
| `created_at` | TIMESTAMP | Creation date |
| `updated_at` | TIMESTAMP | Last update date |

## Sample Data
The SQL file includes sample data:
- Slim Bottle (350ml) - 40 units
- Liter Bottle (1L) - 20 units
- Round Gallon (500ml) - 45 units
- Large Bottle (6L) - 2 units

## Features Details

### Stock Statistics
- **Total Items**: Automatically calculated from all products
- **Total Orders**: Tracks order count per product
- **Low Stock Alert**: Highlights products below threshold
- **New Stock**: Shows products with recent additions

### Added Stock Tracking
- Tracks newly added stock separately
- Displays as a blue badge in the table
- Deducted first when removing stock
- Helps track restocking operations

### Low Stock Warnings
- Products with stock ≤ threshold show red "Low Stock" badge
- Automatically counted in statistics
- Can be filtered using the dropdown

### Last Restocked Date
- Automatically updated when adding stock
- Displayed in YYYY-MM-DD format
- Shows "Never" for products not yet restocked

## Security
- ✅ Session-based authentication required
- ✅ Role-based access (staff and admin only)
- ✅ Input validation on all operations
- ✅ Prevents negative stock quantities
- ✅ SQL injection protection with prepared statements

## Troubleshooting

### Stock page not showing
- Verify you're logged in as staff or admin
- Clear browser cache and refresh
- Check if `stock.php` exists in the root directory

### Cannot add/remove stock
- Check browser console for errors
- Verify database connection in `db_connection.php`
- Ensure stocks table exists in database

### Statistics not updating
- Refresh the page
- Check if `get_stocks.php` is accessible
- Verify database queries are working

## Future Enhancements (Optional)
- Add new product functionality
- Edit product details
- Stock history/audit log
- Export stock report to PDF/Excel
- Email alerts for low stock
- Barcode scanning integration

## Support
If you encounter any issues:
1. Check browser console for JavaScript errors
2. Check PHP error logs
3. Verify database table exists
4. Ensure all files are uploaded correctly

---
**System Version:** 1.0  
**Last Updated:** November 2025  
**Compatible with:** PHP 7.4+, MySQL 5.7+
