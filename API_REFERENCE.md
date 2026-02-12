# E-Commerce API & Function Reference

## 📚 Configuration Functions (config.php)

### Database Connection
```php
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
```

### Security Functions

#### Hash Password
```php
hash_password($password)
// Returns bcrypt hash of password
// Usage: $hashed = hash_password("mypassword");
```

#### Verify Password
```php
verify_password($password, $hash)
// Returns true if password matches hash
// Usage: if(verify_password("mypassword", $stored_hash)) { }
```

#### Sanitize Input
```php
sanitize_input($data)
// Removes HTML tags and trims whitespace
// Usage: $clean = sanitize_input($_POST['name']);
```

#### Validate Email
```php
validate_email($email)
// Returns true if valid email format
// Usage: if(validate_email($email)) { }
```

### Authentication Functions

#### Check if User Logged In
```php
is_user_logged_in()
// Returns true if user session exists
// Usage: if(is_user_logged_in()) { }
```

#### Check if Admin Logged In
```php
is_admin_logged_in()
// Returns true if admin session exists
// Usage: if(is_admin_logged_in()) { }
```

#### Get Logged in User ID
```php
get_user_id()
// Returns user_id from session or null
// Usage: $user_id = get_user_id();
```

#### Require User Login
```php
require_login()
// Redirects to login if not authenticated
// Usage: require_login(); // At top of protected page
```

#### Require Admin Login
```php
require_admin_login()
// Redirects to admin login if not authenticated
// Usage: require_admin_login(); // At top of admin page
```

### Response Functions

#### Send JSON Response
```php
send_json_response($data, $http_code)
// Sends JSON response and exits
// Usage: send_json_response(['error' => 'Not found'], 404);
```

---

## 🔐 Database Table Schema

### users
```sql
user_id INT PRIMARY KEY
name VARCHAR(100)
email VARCHAR(100) UNIQUE
password VARCHAR(255) -- bcrypt hash
phone VARCHAR(15)
address TEXT
created_at TIMESTAMP
updated_at TIMESTAMP
```

### products
```sql
product_id INT PRIMARY KEY
name VARCHAR(200)
description TEXT
price DECIMAL(10, 2)
category_id INT FOREIGN KEY
stock INT
image_url VARCHAR(255)
created_at TIMESTAMP
updated_at TIMESTAMP
```

### categories
```sql
category_id INT PRIMARY KEY
category_name VARCHAR(100) UNIQUE
description TEXT
created_at TIMESTAMP
```

### cart
```sql
cart_id INT PRIMARY KEY
user_id INT FOREIGN KEY
product_id INT FOREIGN KEY
quantity INT
added_at TIMESTAMP
```

### orders
```sql
order_id INT PRIMARY KEY
user_id INT FOREIGN KEY
total_amount DECIMAL(10, 2)
status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled')
created_at TIMESTAMP
updated_at TIMESTAMP
```

### order_items
```sql
order_item_id INT PRIMARY KEY
order_id INT FOREIGN KEY
product_id INT FOREIGN KEY
quantity INT
price DECIMAL(10, 2)
```

### admin_users
```sql
admin_id INT PRIMARY KEY
username VARCHAR(100) UNIQUE
email VARCHAR(100) UNIQUE
password VARCHAR(255)
created_at TIMESTAMP
```

---

## 🔗 API Endpoints & Parameters

### User Registration
```
File: register.php
Method: POST
Parameters:
  - action: "register"
  - name: string (required)
  - email: string (required, valid email)
  - password: string (required, min 6 chars)
  - confirm_password: string (required, must match password)
Response: Redirect to login on success
```

### User Login
```
File: login.php
Method: POST
Parameters:
  - action: "login"
  - email: string (required)
  - password: string (required)
Response: Session set, redirect to index on success
```

### Product Search & Filter
```
File: products.php
Method: GET
Parameters:
  - search: string (optional, search term)
  - category: int (optional, category_id)
  - sort: string (optional, 'latest'|'name'|'price_low'|'price_high')
  - page: int (optional, page number)
Response: Filtered products with pagination
```

### Add to Cart
```
File: cart_actions.php
Method: POST
Parameters:
  - action: "add"
  - product_id: int (required)
  - quantity: int (optional, default 1)
Response: Redirect to referrer with success message
```

### Update Cart
```
File: cart.php
Method: POST
Parameters:
  - action: "update"
  - product_id: int (required)
  - quantity: int (required, 0 to remove)
Response: Cart page reloads
```

### Place Order
```
File: checkout.php
Method: POST
Parameters:
  - action: "place_order"
Response: Redirect to orders.php with success message
```

### Admin Login
```
File: admin/login.php
Method: POST
Parameters:
  - action: "login"
  - username: string (required)
  - password: string (required)
Response: Session set, redirect to dashboard on success
```

### Add Product
```
File: admin/add-product.php
Method: POST
Parameters:
  - name: string (required)
  - description: string (required)
  - price: float (required, > 0)
  - category_id: int (required, > 0)
  - stock: int (required, >= 0)
  - image: file (optional)
Response: Redirect to manage-products.php on success
```

### Update Product
```
File: admin/edit-product.php
Method: POST
Parameters:
  - product_id: int (required)
  - name: string (required)
  - description: string (required)
  - price: float (required, > 0)
  - category_id: int (required)
  - stock: int (required)
  - image: file (optional)
  - current_image: string (current image filename)
Response: Redirect to manage-products.php on success
```

### Update Order Status
```
File: admin/manage-orders.php
Method: POST
Parameters:
  - status: enum (required, 'pending'|'processing'|'shipped'|'delivered'|'cancelled')
Response: Redirect to manage-orders.php on success
```

---

## 🎨 CSS Classes & Styling

### Buttons
```css
.btn                    /* Base button class */
.btn-primary           /* Blue button */
.btn-secondary         /* Gray button */
.btn-danger            /* Red button */
.btn-sm                /* Small button */
.btn-block             /* Full width button */
```

### Alerts
```css
.alert                 /* Base alert */
.alert-success         /* Green alert */
.alert-error           /* Red alert */
.alert-warning         /* Yellow alert */
```

### Status Badges
```css
.status-badge          /* Base badge */
.status-pending        /* Yellow */
.status-processing     /* Blue */
.status-shipped        /* Purple */
.status-delivered      /* Green */
.status-cancelled      /* Red */
```

### Layout Classes
```css
.container             /* Max width 1200px, centered */
.products-grid         /* Responsive grid layout */
.form-group            /* Form field spacing */
.form-row              /* Multi-column form layout */
```

---

## 🚀 JavaScript Functions (script.js)

### Add to Cart
```javascript
addToCart(productId, quantity)
// Adds product to cart via AJAX
// Usage: addToCart(5, 2);
```

### Remove from Cart
```javascript
removeFromCart(productId)
// Shows confirmation then removes item
// Usage: removeFromCart(5);
```

### Update Cart Quantity
```javascript
updateCartQuantity(productId, quantity)
// Updates item quantity in cart
// Usage: updateCartQuantity(5, 3);
```

### Update Cart Count
```javascript
updateCartCount()
// Fetches and updates cart item count
// Usage: updateCartCount();
```

### Search Products
```javascript
searchProducts(query)
// Redirects to products page with search term
// Usage: searchProducts("headphones");
```

### Sort Products
```javascript
sortProducts(sortBy)
// Sorts products by specified method
// Usage: sortProducts("price_low");
```

### Validate Email
```javascript
isValidEmail(email)
// Returns true if valid email format
// Usage: if(isValidEmail(email)) { }
```

### Validate Login Form
```javascript
validateLoginForm()
// Validates login form inputs
// Usage: return validateLoginForm();
```

### Validate Register Form
```javascript
validateRegisterForm()
// Validates registration form inputs
// Usage: return validateRegisterForm();
```

---

## 📊 Database Query Examples

### Get User by Email
```php
$stmt = $conn->prepare('SELECT * FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
```

### Get Products with Filter
```php
$stmt = $conn->prepare('
    SELECT * FROM products 
    WHERE category_id = ? AND price > ?
    ORDER BY price ASC
    LIMIT 10
');
$stmt->bind_param('id', $category_id, $min_price);
$stmt->execute();
$result = $stmt->get_result();
```

### Get Cart Items
```php
$stmt = $conn->prepare('
    SELECT c.*, p.name, p.price, p.stock
    FROM cart c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = ?
');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
```

### Create Order
```php
$stmt = $conn->prepare('
    INSERT INTO orders (user_id, total_amount, status)
    VALUES (?, ?, "pending")
');
$stmt->bind_param('id', $user_id, $total);
$stmt->execute();
$order_id = $stmt->insert_id;
```

---

## 🔒 Security Best Practices Implemented

### SQL Injection Prevention
```php
// ❌ UNSAFE - Never do this
$query = "SELECT * FROM users WHERE email = '{$_POST['email']}'";

// ✅ SAFE - Use prepared statements
$stmt = $conn->prepare('SELECT * FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
```

### Password Security
```php
// ❌ UNSAFE
$password = $_POST['password']; // Store as plain text
if($stored_password == $_POST['password']) { } // Direct comparison

// ✅ SAFE
$password_hash = hash_password($_POST['password']);
if(verify_password($_POST['password'], $stored_hash)) { }
```

### XSS Prevention
```php
// ❌ UNSAFE
echo "Hello " . $_GET['name'];

// ✅ SAFE
echo "Hello " . htmlspecialchars($_GET['name']);
```

---

## 📋 Configuration Constants (config.php)

```php
DB_HOST        = 'localhost'
DB_USER        = 'root'
DB_PASSWORD    = ''
DB_NAME        = 'ecommerce_db'
SITE_URL       = 'http://localhost/E-commerce/'
SITE_NAME      = 'E-Commerce Store'
```

---

## 🎯 Common Tasks

### Create New Product
1. Go to `/admin/add-product.php`
2. Fill in product details
3. Upload image (optional)
4. Click "Add Product"
5. Product appears in catalog

### Process Order
1. Go to `/admin/manage-orders.php`
2. Click "Edit" on order
3. Change status dropdown
4. Click "Update Status"
5. Customer sees updated status

### Add Category
1. Edit `db/database.sql`
2. Add new INSERT statement
3. Re-import database
4. Or use admin interface (to be added)

---

## 📞 Error Handling

### Database Errors
```php
if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed']));
}
```

### Query Errors
```php
if (!$stmt->execute()) {
    $_SESSION['error'] = 'Operation failed';
}
```

### Validation Errors
```php
if (empty($name)) {
    $_SESSION['error'] = 'Name is required';
}
```

---

## 🧪 Testing Checklist

- [ ] User registration with valid data
- [ ] User registration with duplicate email
- [ ] User login with correct credentials
- [ ] User login with wrong password
- [ ] Product search functionality
- [ ] Product filtering by category
- [ ] Product sorting
- [ ] Add to cart with quantity
- [ ] Update cart quantity
- [ ] Remove from cart
- [ ] Checkout process
- [ ] Order placement
- [ ] Order status update
- [ ] Admin login
- [ ] Add product
- [ ] Edit product
- [ ] Delete product
- [ ] Update order status
- [ ] Admin logout
- [ ] SQL injection attempts (should fail)
- [ ] XSS attempts (should be sanitized)

---

**API Reference Version**: 1.0  
**Last Updated**: January 2024  
**Status**: Complete ✅
