# 🚀 Quick Setup Guide - Stock & Reservation System

## Problem: Stock not showing on products page?

Follow these steps IN ORDER:

---

## ✅ Step 1: Run SQL Files

### 1.1 Create Stocks Table
1. Open **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Click on database **"system"** (left sidebar)
3. Click **"SQL"** tab (top menu)
4. Open file: `sql/create_stocks_table.sql`
5. Copy ALL contents and paste into SQL window
6. Click **"Go"** button
7. Should see: ✅ "4 rows inserted"

### 1.2 Create Reservations & Mapping Tables
1. Still in **phpMyAdmin** SQL tab
2. Open file: `sql/create_reservations_table.sql`
3. Copy ALL contents and paste into SQL window
4. Click **"Go"** button
5. Should see: ✅ "2 tables created" and "4 rows inserted"

---

## ✅ Step 2: Verify Tables Created

Visit: `http://localhost/system/test_api.php`

You should see:
- ✅ Database Connection: Connected
- ✅ Table 'stocks' EXISTS → Has 4 records
- ✅ Table 'product_stock_mapping' EXISTS
- ✅ Table 'reservations' EXISTS

Mappings should show:
- SLIM BOTTLE → Stock ID 1
- SLIM GALLON → Stock ID 2
- ROUND GALLON → Stock ID 3
- LARGE BOTTLE → Stock ID 4

**If you see ❌ marks:** Go back to Step 1 and run the SQL files again.

---

## ✅ Step 3: Test the API

On same page (`test_api.php`):
1. Click **"Run API Test"** button
2. Should see response with products array
3. Each product should show stock count

Example response:
```json
{
  "success": true,
  "products": [
    {
      "product_name": "SLIM BOTTLE",
      "current_stock": 40,
      "in_stock": true
    }
  ],
  "count": 4
}
```

---

## ✅ Step 4: Check Products Page

1. Go to: `http://localhost/system/products.php`
2. Press **F12** to open Developer Tools
3. Click **"Console"** tab
4. Refresh page

You should see logs:
```
Loading product stocks...
Response status: 200
Stock data received: {success: true, products: Array(4), count: 4}
Product cards found: 4
Processing product: SLIM BOTTLE
Stock found for SLIM BOTTLE: {product_name: 'SLIM BOTTLE', current_stock: 40, ...}
```

5. Look at products - should now see stock badges!
   - **Green badge**: "In Stock (40)"
   - **Orange badge**: "Low Stock (5)" (if stock is low)
   - **Red badge**: "SOLD OUT" (if stock is 0)

---

## ✅ Step 5: Test Stock Management

1. Login as **staff** or **admin**
2. Go to **Stock** page (sidebar menu)
3. You should see stock table with 4 products
4. Try clicking **"+ Add"** button
5. Add stock to any product
6. Go back to products page
7. Stock count should update!

---

## 🔧 Troubleshooting

### Issue: "Tables not created" error

**Solution:**
1. Go to phpMyAdmin
2. Select "system" database
3. Run `sql/create_stocks_table.sql`
4. Run `sql/create_reservations_table.sql`
5. Check that tables appear in left sidebar

### Issue: Stock badges not showing

**Check these:**
1. Open browser console (F12) - Any errors?
2. Visit `test_api.php` - Does API work?
3. Product names must match EXACTLY:
   - Page: `SLIM BOTTLE`
   - Database: `SLIM BOTTLE`
   - Case sensitive!

### Issue: "Product not found" when reserving

**Solution:**
Make sure product_stock_mapping has correct entries:
```sql
SELECT * FROM product_stock_mapping;
```

Should show 4 rows linking products to stocks.

### Issue: Stock page shows error

**Check:**
1. Are you logged in as staff/admin?
2. Visit `test_stock_setup.php` to verify tables
3. Check browser console for errors

---

## 📊 What Each File Does

**SQL Files:**
- `create_stocks_table.sql` - Creates stocks table with sample data
- `create_reservations_table.sql` - Creates reservations + mapping tables

**PHP Backend:**
- `db_connection.php` - Database connection
- `get_product_stock.php` - API to fetch stock data (PUBLIC)
- `create_reservation.php` - Create customer reservation
- `get_stocks.php` - Get stocks for management page (STAFF/ADMIN)
- `add_stock.php` - Add stock (STAFF/ADMIN)
- `remove_stock.php` - Remove stock (STAFF/ADMIN)

**Frontend:**
- `products.php` - Shows products with stock badges
- `stock.php` - Stock management page for staff/admin
- `js/products.js` - Loads stock data and handles reservations
- `js/stock.js` - Stock management functionality
- `css/products.css` - Stock badge styles
- `css/stock.css` - Stock management styles

**Test Files:**
- `test_api.php` - Test API and verify setup ⭐ USE THIS FIRST
- `test_stock_setup.php` - Check if tables exist

---

## ✨ Features Working After Setup

### For Customers:
- See real-time stock on products page
- Green badge = In stock
- Orange badge = Low stock (warning)
- Red badge = Sold out
- Reserve button appears when sold out
- Get notifications

### For Staff/Admin:
- View all stock in Stock Management
- Add stock to products
- Remove stock from products
- See statistics (total items, low stock alerts, etc.)
- Filter by stock status

---

## 🎯 Quick Test Checklist

- [ ] Ran `create_stocks_table.sql` in phpMyAdmin
- [ ] Ran `create_reservations_table.sql` in phpMyAdmin
- [ ] Visited `test_api.php` - all ✅ green checkmarks
- [ ] Clicked "Run API Test" - got products array
- [ ] Visited `products.php` - see stock badges
- [ ] Opened browser console - see stock loading logs
- [ ] Login as staff - can access Stock page
- [ ] Can add/remove stock
- [ ] Stock updates reflect on products page

---

## 📞 Still Having Issues?

1. Check PHP error log: `xampp/php/logs/php_error_log`
2. Check Apache error log: `xampp/apache/logs/error.log`
3. Visit `test_api.php` and share what you see
4. Open browser console on products page - share errors
5. Share screenshot of phpMyAdmin showing tables

---

**Last Updated:** November 2025  
**PHP Version Required:** 7.4+  
**MySQL Version Required:** 5.7+  
**Browser:** Any modern browser (Chrome, Firefox, Edge, Safari)
