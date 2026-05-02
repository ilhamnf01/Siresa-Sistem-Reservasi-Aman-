# TODO - SIRESA Project Fixes

## Step 1: Core Infrastructure ✅
- [x] Update `core/Controller.php` - Add flash message helpers & CSRF protection
- [x] Update `index.php` - Add /cancel-booking route

## Step 2: Controllers ✅
- [x] Update `controllers/AuthController.php` - CSRF token generation, optimize login, flash welcome
- [x] Update `controllers/BookingController.php` - Input validation, flash messages, CSRF check, redirect after reserve, fitur cancel untuk pelanggan

## Step 3: Models ✅
- [x] Update `models/AssetModel.php` - Fix availability logic (show all assets with booking count)
- [x] Update `models/ReservationModel.php` - Add findById method for customer cancel

## Step 4: Views - Login Page (Complete Redesign) ✅
- [x] Redesign `views/auth/login.php` - Modern, interactive, animated UI with floating shapes
- [x] Update `public/assets/css/style.css` - Login-specific styles, responsive, flash messages
- [x] Update `public/assets/js/script.js` - Login interactivity, password toggle, loading state

## Step 5: Views - Admin ✅
- [x] Update `views/admin/manage_booking.php` - Fix navigation (add availability link), flash messages, CSRF tokens, confirm dialogs
- [x] Update `views/admin/profile.php` - Fix navigation for all roles, flash messages, CSRF token

## Step 6: Views - Customer ✅
- [x] Update `views/customer/dashboard.php` - Flash messages display
- [x] Update `views/customer/check_availability.php` - Role-aware nav, CSRF token, flash messages, min date validation, booking count indicator
- [x] Update `views/customer/history.php` - Role-aware nav, add cancel button for pending bookings, flash messages, CSRF token

## Step 7: Views - Auditor ✅
- [x] Update `views/auditor/dashboard.php` - Fix navigation (add availability link), flash messages

## Step 8: Testing & Verification 🔄
- [x] Verify login page modern UI
- [x] Verify admin can approve/cancel with CSRF protection
- [x] Verify customer can book and cancel own pending booking
- [x] Verify auditor dashboard access and navigation
- [x] Verify flash messages appear and auto-hide
- [x] Verify CSRF protection on all POST forms
- [x] Verify input validation (date not past, end > start time)

