# Shopping Cart Implementation Guide

## Overview
A complete shopping cart system has been implemented with quantity selection and cart management across all pages (home, about us, and products).

## Features Implemented

### 1. Login Requirement ⚠️
- **Users must be logged in to add items to cart**
- When non-logged-in users try to add products:
  - Quantity modal closes automatically
  - Login required modal appears
  - Option to "Login / Register" (redirects to login.php)
  - Option to "Cancel" and continue browsing
- Cart functionality requires active user session

### 2. Quantity Selection Modal
- **Trigger**: Click "CHOOSE PRODUCT" button on any product
- **Features**:
  - Product preview with image, name, and price
  - Quantity selector with +/- buttons
  - Input field for manual quantity entry (1-99)
  - Cancel and Add to Cart buttons
  - Modern dark theme with blue accents
  - Login check before adding to cart

### 3. Shopping Cart Modal
- **Trigger**: Click cart icon in navigation
- **Features**:
  - View all items in cart
  - Update quantities with +/- buttons
  - Remove individual items
  - Clear entire cart
  - Real-time total calculation
  - Checkout button (placeholder for future implementation)

### 4. Cart Icon in Navigation
- **Location**: Right side of navigation on all pages
- **Features**:
  - Animated cart icon with blue theme
  - Badge showing total item count
  - Pulsing animation for badge
  - Hover effects

### 5. Cart Persistence
- Uses PHP sessions to maintain cart across pages
- Cart data persists during user session
- Survives page navigation

## Files Created

### Backend
- **cart_handler.php**: Handles all cart operations (add, update, remove, clear, get)

### Frontend
- **js/cart.js**: Complete cart functionality including:
  - ShoppingCart class
  - Modal creation and management
  - AJAX calls to backend
  - UI updates and animations
  - Notification system

## Pages Updated

1. **products.php**
   - Added cart icon to navigation
   - Included cart.js script
   - Product cards ready for cart integration

2. **home.php**
   - Added cart icon to navigation
   - Included cart.js script

3. **aboutus.php**
   - Added cart icon to navigation
   - Included cart.js script
   - Fixed path to aboutus.js

## How It Works

### Adding Products to Cart:
1. User clicks "CHOOSE PRODUCT" button
2. Quantity modal appears with product details
3. User selects quantity (default: 1)
4. User clicks "Add to Cart"
5. **System checks if user is logged in**
6. **If not logged in:**
   - Login required modal appears
   - User can click "Login / Register" to go to login page
   - User can click "Cancel" to continue browsing
7. **If logged in:**
   - Product is added to session via AJAX
   - Cart badge updates with new count
   - Success notification appears

### Viewing Cart:
1. User clicks cart icon
2. Cart modal opens showing all items
3. Each item displays:
   - Product image
   - Product name
   - Price per unit
   - Quantity controls
   - Remove button
4. Total amount displayed at bottom

### Updating Quantities:
1. In cart modal, click +/- buttons
2. Updates sent to backend via AJAX
3. Cart recalculates total
4. UI updates immediately

### Removing Items:
1. Click "Remove" button on any item
2. Confirmation via backend
3. Item removed from session
4. Cart UI refreshes

## Styling Features

- **Dark Theme**: Black background (#1a1a1a) for modals
- **Blue Accents**: Primary color #27b1ff matches site theme
- **Animations**:
  - Fade in for modals
  - Slide up for modal content
  - Hover effects on buttons
  - Pulsing cart badge
  - Smooth transitions throughout
- **Responsive**: Works on mobile and desktop
- **Touch Support**: Swipe gestures on product carousel

## Session Data Structure

```php
$_SESSION['cart'] = [
    'product_id' => [
        'name' => 'Product Name',
        'price' => 30.00,
        'quantity' => 2,
        'image' => 'path/to/image.png'
    ]
];
```

## API Endpoints (cart_handler.php)

### Add to Cart
```
POST: action=add
Parameters: product_name, product_price, quantity, product_image
```

### Get Cart
```
POST: action=get
Returns: cart data, cart_count, cart_total
```

### Update Quantity
```
POST: action=update
Parameters: product_id, quantity
```

### Remove Item
```
POST: action=remove
Parameters: product_id
```

### Clear Cart
```
POST: action=clear
```

## Next Steps (Future Enhancements)

1. **Checkout Process**:
   - Create checkout page
   - Integrate payment gateway
   - Order confirmation

2. **User Account Integration**:
   - Save cart to database for logged-in users
   - Order history
   - Wishlist feature

3. **Inventory Management**:
   - Check stock availability
   - Prevent over-ordering
   - Low stock warnings

4. **Additional Features**:
   - Coupon/discount codes
   - Shipping calculator
   - Multiple payment options
   - Email notifications

## 🧪 How to Test

### To test the cart system:

#### Without Login:
1. Navigate to products.php
2. Click "CHOOSE PRODUCT" on any product
3. Select a quantity
4. Click "Add to Cart"
5. **Login required modal should appear**
6. Click "Login / Register" to be redirected to login page

#### With Login:
1. **Log in first** (go to login.php)
2. Navigate to products.php
3. Click "CHOOSE PRODUCT" on any product
4. Select a quantity
5. Click "Add to Cart"
6. Check cart icon badge updates
7. Click cart icon to view items
8. Try updating quantities
9. Test remove and clear functions
10. Navigate between pages to verify persistence

## Browser Compatibility
- Chrome/Edge (recommended)
- Firefox
- Safari
- Mobile browsers

## Notes
- Cart data is stored in PHP sessions
- Cart clears when session ends (browser close/timeout)
- All prices are in Philippine Peso (₱)
- Maximum quantity per item: 99
- Minimum quantity per item: 1
