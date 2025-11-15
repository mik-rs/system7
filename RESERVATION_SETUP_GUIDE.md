# Product Stock & Reservation System - Setup Guide

## Overview
A complete product stock tracking and reservation system that:
- Shows real-time stock status on product pages
- Changes "ORDER" button to "SOLD OUT" when stock is 0
- Adds "RESERVE" button for customers when products are sold out
- Links products to stock inventory
- Allows customers to reserve out-of-stock products

## Features Implemented

### 📦 Stock Display
- **In Stock Badge**: Green badge showing available quantity
- **Low Stock Badge**: Orange pulsing badge warning of low inventory
- **Sold Out Badge**: Red badge when stock reaches 0
- **Real-time Updates**: Stock refreshes on page load

### 🛒 Button States
- **In Stock**: Shows "CHOOSE PRODUCT" button (normal blue)
- **Low Stock**: Shows "CHOOSE PRODUCT" button with warning badge
- **Sold Out**: Shows "SOLD OUT" button (grayed out) + "RESERVE" button (orange)

### 🔔 Reservation System
- Customers can reserve sold-out products
- One reservation per product per customer
- Prevents duplicates
- Tracks reservation status (pending/fulfilled/cancelled)

## Setup Instructions

### 1. Run SQL Migration
Execute the SQL file to create tables:

```bash
# In phpMyAdmin:
1. Select your database
2. Click "SQL" tab
3. Copy and paste from: sql/create_reservations_table.sql
4. Click "Go"
```

This creates two tables:
- `reservations` - Stores customer reservations
- `product_stock_mapping` - Links products to stock inventory

### 2. Verify Product Mapping
Default mappings created:
- SLIM BOTTLE → Stock ID 1
- SLIM GALLON → Stock ID 2
- ROUND GALLON → Stock ID 3
- LARGE BOTTLE → Stock ID 4

### 3. Test the System

**Test Stock Display:**
1. Go to products.php
2. You should see stock badges on each product
3. Check if badges match actual stock levels

**Test Sold Out State:**
1. In stock management, set a product's stock to 0
2. Refresh products.php
3. Product should show "SOLD OUT" badge and button
4. "RESERVE" button should appear for logged-in users

**Test Reservation:**
1. Login as a customer
2. Click "RESERVE" on a sold-out product
3. Confirm the reservation
4. Check success notification

## Files Created

### SQL
- `sql/create_reservations_table.sql` - Database schema

### PHP Backend
- `get_product_stock.php` - Fetch stock data for products
- `create_reservation.php` - Create customer reservation
- `get_my_reservations.php` - Get user's reservations
- `cancel_reservation.php` - Cancel a reservation

### Frontend
- Updated `products.php` - Product cards with stock badges
- Updated `css/products.css` - Stock badge styles
- Updated `js/products.js` - Stock loading & reservation logic

## Database Schema

### `reservations` Table
| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) | Primary key |
| user_id | INT(11) | Customer ID |
| stock_id | INT(11) | Stock item ID |
| product_name | VARCHAR(255) | Product name |
| unit_size | VARCHAR(50) | Unit size |
| quantity | INT(11) | Reserved quantity |
| status | ENUM | pending/fulfilled/cancelled |
| reserved_at | TIMESTAMP | Reservation date |
| fulfilled_at | DATETIME | Fulfillment date |

### `product_stock_mapping` Table
| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) | Primary key |
| product_name | VARCHAR(255) | Product name (unique) |
| stock_id | INT(11) | Links to stocks table |

## How It Works

### Stock Display Flow
1. Page loads → JavaScript calls `get_product_stock.php`
2. PHP fetches stock data from `product_stock_mapping` + `stocks`
3. Returns stock levels for each product
4. JavaScript updates badges and buttons accordingly

### Reservation Flow
1. Customer clicks "RESERVE" button
2. JavaScript calls `create_reservation.php` with product name
3. PHP checks:
   - User is logged in
   - Product is actually sold out
   - No duplicate reservation exists
4. Creates reservation record
5. Customer notified via success message

### Stock Restock Impact
When staff adds stock via Stock Management:
1. Stock current_stock increases
2. Product becomes available again
3. Customer sees "IN STOCK" badge instead of "SOLD OUT"
4. "RESERVE" button disappears
5. Normal "CHOOSE PRODUCT" button appears
6. Reservations remain as "pending" for staff to fulfill

## Stock Badge Colors

**Green (In Stock)**
- Stock > low_stock_threshold
- Normal inventory levels
- Example: "In Stock (40)"

**Orange (Low Stock)**
- Stock ≤ low_stock_threshold
- Warning state with pulse animation
- Example: "Low Stock (5)"

**Red (Sold Out)**
- Stock = 0
- Cannot order, can only reserve
- Example: "SOLD OUT"

## Customer Experience

### When Product is In Stock
- See green/orange stock badge
- Click "CHOOSE PRODUCT" to add to cart
- Normal purchase flow

### When Product is Sold Out
- See red "SOLD OUT" badge
- Button shows "SOLD OUT" (grayed out)
- "RESERVE" button appears (orange)
- Click to reserve for later
- Receive confirmation notification

### After Making Reservation
- Can view reservations in dashboard (future feature)
- One reservation per product
- Cannot create duplicate
- Notified when product restocks

## Staff/Admin Actions

### Adding Stock
1. Go to Stock Management
2. Click "+ Add" on product
3. Enter quantity
4. Stock updates immediately
5. Products page automatically updates

### Viewing Reservations
Currently stores in database for future implementation:
- View all pending reservations
- Notify customers when restocked
- Mark reservations as fulfilled

## API Endpoints

### GET `get_product_stock.php`
Returns stock info for all products
```json
{
  "success": true,
  "products": [
    {
      "product_name": "SLIM BOTTLE",
      "stock_id": 1,
      "unit_size": "350ml",
      "current_stock": 40,
      "in_stock": true,
      "is_low_stock": false
    }
  ]
}
```

### POST `create_reservation.php`
Create a reservation
```json
{
  "product_name": "SLIM BOTTLE",
  "quantity": 1
}
```

### GET `get_my_reservations.php`
Get customer's reservations
```json
{
  "success": true,
  "reservations": [...]
}
```

### POST `cancel_reservation.php`
Cancel a reservation
```json
{
  "reservation_id": 123
}
```

## Future Enhancements

- [ ] Show reservations in customer dashboard
- [ ] Email notifications when products restock
- [ ] Auto-fulfill reservations when stock added
- [ ] Reservation expiry (auto-cancel after X days)
- [ ] Reservation priority queue
- [ ] Stock reservation limits per customer

## Troubleshooting

### Stock badges not showing
- Check browser console for errors
- Verify `get_product_stock.php` is accessible
- Check product_stock_mapping table exists

### Reserve button not working
- Ensure user is logged in as customer
- Check `create_reservation.php` permissions
- Verify reservations table exists

### Stock not updating
- Refresh the page
- Check stock.php is updating database correctly
- Verify product_stock_mapping links are correct

## Product Name Mapping

Make sure product names match exactly:
- Product page: `data-product="SLIM BOTTLE"`
- Stock mapping: `product_name="SLIM BOTTLE"`
- Case sensitive!

If adding new products:
1. Add to `product_stock_mapping` table
2. Update products.php with new card
3. Add matching stock entry in `stocks` table

---
**Version:** 1.0  
**Last Updated:** November 2025  
**Dependencies:** PHP 7.4+, MySQL 5.7+
