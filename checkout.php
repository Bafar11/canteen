<?php
session_start();
require_once 'database.php'; // Contains your MySQLi connection ($conn)

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user_id'];
    
    // Calculate total amount from session cart
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Start database transaction
    $conn->begin_transaction();

    try {
        // 1. Insert into orders table
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'Pending')");
        $stmt->bind_param("id", $user_id, $total_amount);
        $stmt->execute();
        $order_id = $stmt->insert_id;
        $stmt->close();

        // 2. Insert each cart item into order_items table
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($_SESSION['cart'] as $food_id => $item) {
            $stmt_item->bind_param("iiid", $order_id, $food_id, $item['quantity'], $item['price']);
            $stmt_item->execute();
        }
        $stmt_item->close();

        // Commit transaction if all queries succeed
        $conn->commit();
        
        // Clear the cart
        unset($_SESSION['cart']);
        
        // Redirect to success / tracking page
        header("Location: order-success.php?order_id=" . $order_id);
        exit();

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $error = "Checkout failed: " . $e->getMessage();
    }
}
?>