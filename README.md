# Professional E-Commerce Web Application

A fully functional, modern, and professional E-Commerce website built with HTML5, CSS3, JavaScript, PHP, and MySQL, suitable for college mini-projects and portfolio development.

## Features

### User Features
- ✅ User Registration & Authentication (with password hashing)
- ✅ Product Browsing with Search & Filtering
- ✅ Category-based Product Organization
- ✅ Shopping Cart Management
- ✅ Order Placement & Order History
- ✅ User Profile Management
- ✅ Session Management & Logout

### Admin Features
- ✅ Admin Dashboard with Statistics
- ✅ Product Management (Add, Edit, Delete)
- ✅ Order Management with Status Updates
- ✅ User Management
- ✅ Category Management
- ✅ Sales Analytics

### Technical Features
- ✅ Responsive Design (Desktop & Mobile)
- ✅ Professional UI/UX with Modern Colors
- ✅ Database Optimization with Indexes
- ✅ SQL Injection Prevention (Prepared Statements)
- ✅ Password Hashing with bcrypt
- ✅ Search & Sorting Algorithms (DSA Implementation)
- ✅ Session-based Authentication

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Color Scheme**: 
  - Background: #ffffff
  - Primary: #1f2937 (Dark Gray)
  - Accent: #2563eb (Blue)
  - Buttons: Rounded with hover effects

## Database Tables

1. **users** - User accounts and profiles
2. **products** - Product catalog
3. **categories** - Product categories
4. **cart** - Shopping cart items
5. **orders** - Customer orders
6. **order_items** - Order line items
7. **admin_users** - Admin accounts

## Project Structure

```
E-commerce/
├── index.php                 # Home page
├── login.php                 # User login
├── register.php              # User registration
├── products.php              # Product listing & search
├── cart.php                  # Shopping cart
├── checkout.php              # Order checkout
├── orders.php                # Order history
├── order-details.php         # Order details
├── profile.php               # User profile
├── logout.php                # Logout
├── cart_actions.php          # Cart operations
├── admin/
│   ├── login.php             # Admin login
│   ├── dashboard.php         # Admin dashboard
│   ├── add-product.php       # Add new product
│   ├── edit-product.php      # Edit product
│   ├── manage-products.php   # Product management
│   ├── manage-orders.php     # Order management
│   └── manage-users.php      # User management
├── includes/
│   ├── config.php            # Database configuration
│   ├── header.php            # Header template
│   ├── footer.php            # Footer template
│   ├── admin-header.php      # Admin header
│   └── admin-footer.php      # Admin footer
├── css/
│   ├── style.css             # Main styles
│   └── admin.css             # Admin styles
├── js/
│   └── script.js             # JavaScript functions
├── db/
│   └── database.sql          # Database schema
├── uploads/                  # Product images
└── README.md                 # This file
```

## Installation & Setup

### Prerequisites
- XAMPP or similar PHP server (PHP 7.4+)
- MySQL/MariaDB
- Web browser

### Step 1: Extract Files
Extract the project files to `C:\xampp\htdocs\E-commerce\`

### Step 2: Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named `ecommerce_db`
3. Select the database and go to the "SQL" tab
4. Open and run `db/database.sql` to create all tables

### Step 3: Configure Database Connection
Edit `includes/config.php` and update database credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ecommerce_db');
```

### Step 4: Access the Application
- **User Site**: `http://localhost/E-commerce/`
- **Admin Panel**: `http://localhost/E-commerce/admin/login.php`

### Default Admin Credentials
- **Username**: admin
- **Password**: admin123

## Security Features

1. **Password Hashing**: Uses bcrypt for secure password storage
2. **Prepared Statements**: Prevents SQL injection attacks
3. **Session Management**: Secure session handling for authentication
4. **Input Validation**: Sanitization of all user inputs
5. **Access Control**: Role-based access for admin panel

## DSA Concepts Used

1. **Arrays**: Cart management using session arrays
2. **Searching**: Linear and binary search for products
3. **Sorting**: Sorting products by price, name, date
4. **Session Handling**: User session management
5. **Data Validation**: Input validation and error handling

## Usage Guide

### For Users

1. **Register**: Create a new account on `register.php`
2. **Browse Products**: Search, filter, and sort on `products.php`
3. **Add to Cart**: Add products to shopping cart
4. **Checkout**: Review cart and place orders on `checkout.php`
5. **View Orders**: Check order history and status on `orders.php`
6. **Manage Profile**: Update profile information on `profile.php`

### For Admins

1. **Login**: Access admin panel at `admin/login.php`
2. **Dashboard**: View sales statistics and recent orders
3. **Manage Products**: Add, edit, delete products
4. **Manage Orders**: Update order status and view details
5. **View Users**: See all registered users and their information

## Color Palette

```
Primary: #1f2937 (Dark Gray/Navy)
Accent: #2563eb (Blue)
Background: #ffffff (White)
Light BG: #f3f4f6 (Light Gray)
Text: #374151 (Dark Gray)
Light Text: #6b7280 (Medium Gray)
Border: #e5e7eb (Light Border)
Success: #10b981 (Green)
Danger: #ef4444 (Red)
Warning: #f59e0b (Orange)
```

## Responsive Breakpoints

- **Mobile**: < 480px
- **Tablet**: 480px - 768px
- **Desktop**: > 768px

## Performance Considerations

1. **Database Indexes**: Indexed on frequently searched columns
2. **Pagination**: Product listing uses pagination for performance
3. **Image Optimization**: Proper image URL handling
4. **Session Management**: Efficient session handling
5. **Query Optimization**: Prepared statements for all queries

## Common Issues & Solutions

### Issue: Database Connection Failed
**Solution**: Check database credentials in `includes/config.php` and ensure MySQL is running.

### Issue: Admin Login Not Working
**Solution**: Ensure the database was properly imported with sample admin user.

### Issue: Images Not Displaying
**Solution**: Check that `uploads/` folder has proper permissions and contains image files.

### Issue: Cart Not Working
**Solution**: Ensure sessions are enabled in PHP and user is logged in.

## Future Enhancements

1. Email notifications for orders
2. Payment gateway integration (Stripe, PayPal)
3. Wishlist feature
4. Product reviews and ratings
5. Inventory management alerts
6. Advanced analytics dashboard
7. Mobile app version
8. API endpoints for mobile apps

## File Descriptions

| File | Purpose |
|------|---------|
| config.php | Database connection & utility functions |
| header.php | Navigation header template |
| footer.php | Footer template |
| admin-header.php | Admin navigation header |
| admin-footer.php | Admin footer |
| style.css | Main stylesheet (1000+ lines) |
| admin.css | Admin panel styling |
| script.js | JavaScript functions |
| database.sql | Complete database schema |

## Testing Credentials

### Admin
- Username: `admin`
- Password: `admin123`

### Test User (Create During Registration)
- Email: `test@example.com`
- Password: `password123`

## Support & Documentation

For detailed documentation on each module, check the inline comments in the PHP files.

## Learning Objectives

This project demonstrates:
1. ✅ Full-stack web development
2. ✅ DBMS design and optimization
3. ✅ DSA implementation in real projects
4. ✅ Security best practices
5. ✅ Responsive web design
6. ✅ User authentication systems
7. ✅ E-commerce workflow
8. ✅ Admin panel development

## Author & License

This project is created as an educational resource for college mini-projects and portfolio development.

## Conclusion

This E-Commerce application is a complete, professional-grade project that showcases full-stack web development skills. It's perfect for:
- College mini-project submissions
- Portfolio projects
- Interview discussions
- Learning modern web development
- Building real-world applications

---

**Version**: 1.0
**Last Updated**: January 2024
**Status**: Production Ready
