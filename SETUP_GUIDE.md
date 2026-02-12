# Quick Start Guide - E-Commerce Application

## ⚡ 5-Minute Setup

### Step 1: Database Setup
1. Open **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Click **"New"** to create a new database
3. Name it: `ecommerce_db`
4. Click **"Create"**
5. Select the new database
6. Click the **"SQL"** tab
7. Copy and paste the contents of `db/database.sql`
8. Click **"Go"** to execute

### Step 2: Configuration
1. Edit `includes/config.php`
2. Update these lines if your credentials are different:
```php
define('DB_HOST', 'localhost');      // Usually 'localhost'
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASSWORD', '');           // Your MySQL password
define('DB_NAME', 'ecommerce_db');   // Database name
```

### Step 3: Start Shopping!
- **User Site**: Open `http://localhost/E-commerce/`
- **Admin Panel**: Open `http://localhost/E-commerce/admin/login.php`

---

## 👤 User Account Testing

### Create a New Account
1. Go to `http://localhost/E-commerce/register.php`
2. Fill in the registration form:
   - Full Name: `John Doe`
   - Email: `john@example.com`
   - Password: `password123`
   - Confirm Password: `password123`
3. Click **Register**
4. You'll be redirected to login
5. Login with your credentials
6. Start shopping!

### Test Checkout
1. Browse products on `http://localhost/E-commerce/products.php`
2. Click **"Add to Cart"** on any product
3. Go to **Cart** and review items
4. Click **"Proceed to Checkout"**
5. Verify order details and click **"Place Order"**
6. View your order on **"My Orders"** page

---

## 🔐 Admin Panel Testing

### Login as Admin
1. Go to `http://localhost/E-commerce/admin/login.php`
2. Enter credentials:
   - Username: `admin`
   - Password: `admin123`
3. Click **Login**

### Admin Tasks
1. **Dashboard**: View sales statistics and recent orders
2. **Manage Products**: Add new products, edit, or delete
3. **Manage Orders**: Update order status
4. **View Users**: See all registered customers

---

## 📝 Sample Products

The database includes sample products:
- Wireless Headphones - $79.99
- Cotton T-Shirt - $19.99
- Programming in Python - $29.99
- Stainless Steel Cookware - $99.99
- Running Shoes - $89.99

---

## 🐛 Troubleshooting

### Error: "Connection refused"
**Solution**: Make sure XAMPP MySQL is running:
- Click **Start** next to MySQL in XAMPP Control Panel

### Error: "Table doesn't exist"
**Solution**: Re-run the SQL file:
1. Delete the `ecommerce_db` database
2. Follow **Step 1** again to recreate

### Error: "Login failed"
**Solution**: Check database credentials in `includes/config.php`

### Images Not Showing
**Solution**: Ensure you have images in the `uploads/` folder named:
- `headphones.jpg`
- `tshirt.jpg`
- `python.jpg`
- `cookware.jpg`
- `shoes.jpg`

---

## 📱 Testing Responsive Design

### Desktop View
- Access normally: `http://localhost/E-commerce/`

### Mobile View
- Open Chrome DevTools: Press `F12`
- Click the mobile icon (top-left of DevTools)
- Choose a mobile device
- Test all pages

---

## ✅ Feature Checklist

- [ ] User Registration working
- [ ] User Login working
- [ ] Product browsing working
- [ ] Search functionality working
- [ ] Cart operations working
- [ ] Order placement working
- [ ] Order history showing
- [ ] Admin login working
- [ ] Add product working
- [ ] Edit product working
- [ ] Delete product working
- [ ] Manage orders working
- [ ] Responsive design working

---

## 🔧 File Permissions

If you encounter permission errors, check folder permissions:

**Folders that need write permission:**
- `uploads/` - For product images
- Temporary session folder (usually handled by PHP)

**How to fix (Windows XAMPP):**
1. Right-click the folder
2. Go to **Properties**
3. Click **Security** tab
4. Click **Edit**
5. Select your user
6. Check **Full Control**
7. Click **OK**

---

## 📞 Support

If you encounter any issues:

1. Check that all files are in `C:\xampp\htdocs\E-commerce\`
2. Ensure XAMPP services (Apache & MySQL) are running
3. Clear browser cache: **Ctrl + Shift + Delete**
4. Check PHP error log: `C:\xampp\php\logs\php_error.log`
5. Check MySQL error log: `C:\xampp\mysql\data\error.log`

---

## 🎯 Next Steps

After successful setup:

1. **Customize Colors**: Edit `css/style.css`
   - Search for `--primary`, `--accent`, `--bg-white`

2. **Add More Products**: Use admin panel to add products

3. **Customize Content**: Edit text in `includes/header.php` and `includes/footer.php`

4. **Deployment**: Ready for hosting on any PHP server

---

## 📚 Learning Resources

- **PHP Documentation**: https://www.php.net/manual/
- **MySQL Documentation**: https://dev.mysql.com/doc/
- **CSS Guide**: https://developer.mozilla.org/en-US/docs/Web/CSS
- **JavaScript Guide**: https://developer.mozilla.org/en-US/docs/Web/JavaScript

---

**Congratulations! Your E-Commerce site is ready! 🚀**
