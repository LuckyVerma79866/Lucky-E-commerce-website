<?php
include 'includes/config.php';

// Handle AJAX requests for cart operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    
    if (!is_user_logged_in()) {
        send_json_response(['error' => 'Please login to continue'], 401);
    }
    
    $user_id = get_user_id();
    $action = $_POST['action'] ?? '';
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    // Handle form submissions (redirect back) and AJAX requests (JSON response)
    if ($action == 'add') {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if ($quantity < 1) $quantity = 1;

        // Check if product exists and has stock
        $stmt = $conn->prepare('SELECT stock FROM products WHERE product_id = ?');
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $product = $result->fetch_assoc();
            if ($product['stock'] >= $quantity) {
                // Check if already in cart
                $check_stmt = $conn->prepare('SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?');
                $check_stmt->bind_param('ii', $user_id, $product_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();

                if ($check_result->num_rows > 0) {
                    // Update quantity
                    $cart_item = $check_result->fetch_assoc();
                    $new_quantity = $cart_item['quantity'] + $quantity;
                    $update_stmt = $conn->prepare('UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?');
                    $update_stmt->bind_param('iii', $new_quantity, $user_id, $product_id);
                    $update_stmt->execute();
                    $update_stmt->close();
                } else {
                    // Insert new cart item
                    $insert_stmt = $conn->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
                    $insert_stmt->bind_param('iii', $user_id, $product_id, $quantity);
                    $insert_stmt->execute();
                    $insert_stmt->close();
                }

                if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    // AJAX request - return JSON
                    send_json_response(['success' => 'Product added to cart!']);
                } else {
                    // Form submission - redirect back
                    $_SESSION['success'] = 'Product added to cart!';
                    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'products.php'));
                    exit();
                }
            } else {
                if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                    send_json_response(['error' => 'Insufficient stock'], 400);
                } else {
                    $_SESSION['error'] = 'Insufficient stock';
                    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'products.php'));
                    exit();
                }
            }
        } else {
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                send_json_response(['error' => 'Product not found'], 404);
            } else {
                $_SESSION['error'] = 'Product not found';
                header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'products.php'));
                exit();
            }
        }
        $stmt->close();
    }
}
?>
