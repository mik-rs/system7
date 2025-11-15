# 📋 Reservations Management System - Complete Guide

## Overview
A comprehensive reservations management system for staff and admin to view, track, and manage customer product reservations.

## Features Implemented

### 📊 **Dashboard Statistics**
- **Pending Reservations** - Reservations waiting to be fulfilled
- **Fulfilled** - Successfully completed reservations
- **Cancelled** - Cancelled reservations  
- **Total Reservations** - Overall count

### 🔍 **Search & Filter**
- Search by customer name, email, product name, or reservation ID
- Filter by status: All / Pending / Fulfilled / Cancelled
- Real-time filtering

### 📋 **Reservations Table**
Shows for each reservation:
- **Reservation ID** - Unique identifier
- **Customer Info** - Name and email
- **Product Details** - Product name and unit size
- **Quantity** - How many units customer wants to reserve
- **Status Badge** - Visual status indicator (Pending/Fulfilled/Cancelled)
- **Reserved Date** - When reservation was made
- **Current Stock** - Real-time stock availability
- **Actions** - View details, Fulfill, Cancel buttons

### 🎯 **Action Buttons**

**View Button** (Blue)
- Shows full reservation details
- Customer information
- Product information
- Quantity reserved
- Stock availability
- Dates and notes

**Fulfill Button** (Green)
- Marks reservation as fulfilled
- Only enabled when:
  - Status is "pending"
  - Current stock ≥ quantity requested
- Add optional notes
- Records fulfillment date

**Cancel Button** (Red)
- Cancels the reservation
- Only enabled for pending reservations
- Add optional reason
- Preserves record with cancelled status

### 📱 **Modals**

**Details Modal**
- Complete reservation information
- Customer contact details
- Product and quantity
- Stock status
- Timeline (reserved date, fulfilled date)
- Any notes

**Fulfill Modal**
- Confirmation prompt
- Optional notes field
- Updates status to "fulfilled"
- Records timestamp

**Cancel Modal**
- Confirmation prompt
- Optional reason field
- Updates status to "cancelled"

## Files Created

### PHP Backend
- **`reservations.php`** - Main reservations management page
- **`get_all_reservations.php`** - API to fetch all reservations with stats
- **`update_reservation_status.php`** - API to fulfill/cancel reservations

### Frontend
- **`css/reservations.css`** - Complete styling for reservations page
- **`js/reservations.js`** - All JavaScript functionality

### Navigation Updates
Added "Reservations" menu item to all staff/admin pages:
- ✅ dashboard.php
- ✅ order.php
- ✅ sales-report.php
- ✅ stock.php
- ✅ staff_management.php
- ✅ customer_account_management.php
- ✅ profile1.php
- ✅ profile2.php

## How to Access

1. **Login as Staff or Admin**
2. **Click "Reservations" in sidebar menu** (below "Stock")
3. View all customer reservations

## Usage Guide

### Viewing Reservations

1. Page loads automatically showing all reservations
2. Statistics cards show counts at a glance
3. Table displays all details in organized columns

### Searching

1. Type in search bar (top left)
2. Searches across:
   - Customer name
   - Customer email
   - Product name
   - Reservation ID
3. Results filter in real-time

### Filtering by Status

1. Click dropdown: "Filter: All Status"
2. Select: All / Pending / Fulfilled / Cancelled
3. Table updates instantly

### Viewing Full Details

1. Click blue **"View"** button on any reservation
2. Modal shows complete information
3. Click "Close" or X to dismiss

### Fulfilling a Reservation

**When to use:**
- Customer's reserved product is back in stock
- You're ready to contact customer
- Stock quantity ≥ reservation quantity

**Steps:**
1. Click green **"Fulfill"** button (only enabled if stock available)
2. Modal appears with confirmation
3. Optionally add notes (e.g., "Customer notified via email")
4. Click **"Fulfill Reservation"**
5. Status changes to "Fulfilled"
6. Timestamp recorded

**What happens:**
- Reservation marked as complete
- Customer can be notified (manual process for now)
- Record preserved for history

### Cancelling a Reservation

**When to use:**
- Product discontinued
- Customer no longer wants it
- Duplicate reservation
- Other reasons

**Steps:**
1. Click red **"Cancel"** button (only enabled for pending)
2. Modal appears with confirmation
3. Optionally add reason (e.g., "Product discontinued")
4. Click **"Cancel Reservation"**
5. Status changes to "Cancelled"

**What happens:**
- Reservation marked as cancelled
- Record preserved for history
- Frees up the reservation slot

## Status Colors

**🟠 Pending** (Orange/Yellow)
- New reservations
- Waiting to be fulfilled
- Customer expects notification when available

**🟢 Fulfilled** (Green)
- Completed reservations
- Customer was notified
- Product was made available

**🔴 Cancelled** (Red)
- Cancelled reservations
- No longer active
- Kept for records

## Stock Indicators

**Green** - Stock Available (>10 units)
- Can fulfill reservation

**Yellow** - Low Stock (1-10 units)
- May be able to fulfill
- Check exact quantity

**Red** - Out of Stock (0 units)
- Cannot fulfill yet
- Wait for restock

## Smart Features

### Auto-Enable/Disable Fulfill Button
- Automatically checks if stock is available
- Compares current stock vs. requested quantity
- Disables if insufficient stock
- Re-enables when stock is added

### Real-time Stock Display
- Shows current stock level
- Color-coded for quick assessment
- Updates after stock management changes

### Quantity Highlighting
- Requested quantity shown in large, bold text
- Easy to see how many units customer wants
- Blue color for emphasis

## Workflow Example

**Scenario: Customer reserved 2 units of "SLIM BOTTLE"**

1. **Customer Action:**
   - Visits products.php
   - Sees "SOLD OUT"
   - Clicks "RESERVE"
   - Reservation created

2. **Staff Sees:**
   - Reservation appears in table
   - Status: Pending (orange)
   - Quantity: 2 units
   - Current Stock: 0 units
   - Fulfill button: DISABLED (not enough stock)

3. **Stock Added:**
   - Staff goes to Stock Management
   - Adds 10 units of SLIM BOTTLE
   - Returns to Reservations page

4. **Now Staff Can:**
   - Fulfill button: ENABLED (stock available)
   - Clicks "Fulfill"
   - Adds note: "Called customer, ready for pickup"
   - Confirms fulfillment

5. **Result:**
   - Status changes to Fulfilled (green)
   - Fulfilled date recorded
   - Customer ready to order

## API Endpoints

### GET `get_all_reservations.php`
Fetches all reservations with customer and stock details

**Response:**
```json
{
  "success": true,
  "reservations": [
    {
      "id": 1,
      "user_id": 5,
      "customer_name": "john_doe",
      "customer_email": "john@example.com",
      "customer_full_name": "John Doe",
      "product_name": "SLIM BOTTLE",
      "unit_size": "350ml",
      "quantity": 2,
      "status": "pending",
      "reserved_at": "2025-01-15 10:30:00",
      "current_stock": 0,
      "stock_id": 1
    }
  ],
  "stats": {
    "total": 10,
    "pending": 5,
    "fulfilled": 3,
    "cancelled": 2
  }
}
```

### POST `update_reservation_status.php`
Updates reservation status (fulfill or cancel)

**Request:**
```json
{
  "reservation_id": 1,
  "status": "fulfilled",
  "notes": "Customer notified via email"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Reservation marked as fulfilled"
}
```

## Database Schema

### Reservations Table
Uses existing `reservations` table created earlier:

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
| notes | TEXT | Staff notes |

## Permissions

**Who can access:**
- ✅ Staff
- ✅ Admin
- ❌ Customers (have their own dashboard view)

**Access check:**
- Requires login
- Checks session role
- Redirects if unauthorized

## Design Features

### Color Scheme
- **Primary Blue**: #27b1ff (actions, highlights)
- **Success Green**: #10b981 (fulfilled, success)
- **Warning Orange**: #f59e0b (pending, low stock)
- **Danger Red**: #ef4444 (cancelled, out of stock)
- **Neutral Gray**: #64748b (text, borders)

### Responsive Design
- Mobile-friendly
- Stacks on small screens
- Touch-friendly buttons
- Readable fonts

### Animations
- Smooth modal transitions
- Hover effects on buttons
- Slide-in notifications
- Loading states

## Future Enhancements

- [ ] Auto-notify customers via email when fulfilled
- [ ] Bulk actions (fulfill multiple at once)
- [ ] Export reservations to CSV
- [ ] Reservation priority queue
- [ ] Auto-fulfill when stock is added
- [ ] Customer notification settings
- [ ] Reservation expiry dates
- [ ] SMS notifications

## Troubleshooting

### Reservations not loading
- Check if logged in as staff/admin
- Verify database connection
- Check browser console for errors
- Ensure `reservations` table exists

### Fulfill button disabled
- Check current stock level
- Ensure stock ≥ quantity requested
- Try refreshing page
- Go to Stock page and verify stock

### Can't update status
- Verify session is active
- Check if reservation exists
- Ensure proper permissions
- Check network tab for API errors

---

**Created:** November 2025  
**Version:** 1.0  
**Access Level:** Staff & Admin Only  
**Dependencies:** Stock Management System, User Authentication
