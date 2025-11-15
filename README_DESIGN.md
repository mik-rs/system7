# PureWaterSys - Static Design Files

## Overview
This folder contains static HTML/CSS design files for the login and signup pages. All PHP functionality has been removed - these are pure frontend design files.

## Files

### HTML Pages
- **`login.html`** - Login page design
- **`signup.html`** - Signup page design

### CSS Styles
- **`css/login.css`** - Login page styles
- **`css/signup.css`** - Signup page styles

### Images
- **`picture/`** - Product images and graphics

## Features

### Login Page (`login.html`)
- Email input field
- Password input field
- Show/Hide password toggle (JavaScript)
- "Sign up" link to registration page
- Responsive design (50% page width white background)
- Black background with product showcase
- Modern UI with blue accent color (#27b1ff)

### Signup Page (`signup.html`)
- Email input field
- Contact number input field
- Password input field
- Confirm password input field
- Show/Hide password toggle (JavaScript)
- Password matching validation (JavaScript)
- "Log In" link to login page
- Responsive design (50% page width white background)
- Black background with product showcase

## Design Specifications

### Colors
- Primary Blue: `#27b1ff`
- Primary Dark: `#1a9de6`
- Text Dark: `#0f172a`
- Text Muted: `#64748b`
- Background Dark: `#000000`
- White: `#ffffff`
- Border: `#e2e8f0`

### Typography
- Font Family: Poppins (Google Fonts)
- Font Weights: 400, 500, 600, 700, 800

### Layout
- White form container: 50% page width
- Max width: 800px
- Min width: 520px
- Border radius: 20px
- Responsive breakpoints: 1024px, 768px, 480px

### Visual Effects
- Floating water droplet logo animation
- Hover effects on buttons (lift 2px)
- Box shadows for depth
- Smooth transitions (0.2s - 0.25s)
- Blue glow effects

## Usage

### Opening the Pages
1. Open `login.html` in your web browser for the login page
2. Open `signup.html` in your web browser for the signup page

### Navigation
- Login page has a "Sign up" link that goes to `signup.html`
- Signup page has a "Log In" link that goes to `login.html`

### Form Behavior
- Forms have `action="#"` (no submission)
- Client-side validation is present (HTML5 required attributes)
- JavaScript handles:
  - Show/hide password functionality
  - Password matching validation on signup

## Customization

### Changing Colors
Edit the CSS variables in `css/login.css` or `css/signup.css`:
```css
:root {
  --primary: #27b1ff;
  --primary-dark: #1a9de6;
  --text-dark: #0f172a;
  /* ... more variables */
}
```

### Changing Layout Width
In CSS files, modify:
```css
.login-right {
  width: 50%; /* Change this percentage */
  max-width: 800px;
  min-width: 520px;
}
```

### Changing Images
Replace images in the `picture/` folder, or update image paths in HTML:
```html
<img src="picture/your-image.png" alt="Description" />
```

## Responsive Design

### Desktop (>1024px)
- Full design with 50% width form
- Product showcase visible
- All animations active

### Tablet (768px - 1024px)
- Form width: 55-60%
- Adjusted spacing
- Smaller fonts

### Mobile (<768px)
- Form width: 100%
- Stacked layout
- Simplified spacing
- Branding hidden on very small screens

## Browser Compatibility
- Modern browsers (Chrome, Firefox, Safari, Edge)
- Requires CSS Grid and Flexbox support
- Requires JavaScript for password toggle

## Archive Folder
The `archive/` folder contains removed PHP backend files:
- `process_login.php`
- `process_signup.php`
- `config/db_config.php`
- `database.sql`
- `README_AUTH.md`

These files are kept for reference if backend functionality is needed in the future.

## Notes
- No backend processing - forms don't submit anywhere
- All validation is client-side only
- Images must be in the `picture/` folder
- CSS files must be in the `css/` folder
- Google Fonts (Poppins) loaded from CDN
