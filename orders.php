<?php
session_start();

require_once __DIR__ . '/database.php';

// Check whether the customer is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Escape output to prevent HTML injection
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

try {
    // Fetch orders belonging to the logged-in customer
    $stmt = $pdo->prepare("
        SELECT
            id,
            total_amount,
            status,
            created_at
        FROM orders
        WHERE user_id = :user_id
        ORDER BY created_at DESC, id DESC
    ");

    $stmt->execute([
        ':user_id' => $user_id
    ]);

    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate order statistics
    $totalOrders = count($orders);
    $pendingOrders = 0;
    $readyOrders = 0;

    foreach ($orders as $order) {
        $status = strtolower(trim($order['status']));

        if ($status === 'pending') {
            $pendingOrders++;
        }

        if ($status === 'ready' || $status === 'ready for pickup') {
            $readyOrders++;
        }
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Unable to load your orders. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | Campus Canteen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        nav {
            background: #151515;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            color: white;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
        }

        nav a:hover {
            color: #f0b429;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 35px auto;
        }

        h1 {
            margin-bottom: 25px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .stat-card h3 {
            font-size: 15px;
            color: #777;
            margin-bottom: 12px;
        }

        .stat-card p {
            font-size: 30px;
            font-weight: bold;
        }

        .orders-box {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .orders-box h2 {
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #151515;
            color: white;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #eee;
            color: #333;
        }

        .pending {
            background: #fff0c2;
            color: #8a6100;
        }

        .processing {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .ready {
            background: #dcfce7;
            color: #166534;
        }

        .completed {
            background: #e0e7ff;
            color: #3730a3;
        }

        .cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #777;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: #151515;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .btn:hover {
            background: #333;
        }

        footer {
            background: #151515;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media (max-width: 650px) {
            .stats {
                grid-template-columns: 1fr;
            }

            nav {
                justify-content: center;
            }

            nav a {
                display: inline-block;
                margin: 5px;
            }
        }
    </style>
</head>

<body>

<nav>
    <h2>Campus Canteen</h2>

    <div>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="categories.php">Categories</a>
        <a href="orders.php">Orders</a>
        <a href="dashboard.php">Dashboard</a>
    </div>
</nav>

<div class="container">

    <h1>My Orders</h1>

    <!-- Order Statistics -->
    <div class="stats">

        <div class="stat-card">
            <h3>Total Orders</h3>
            <p><?= $totalOrders ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending Orders</h3>
            <p><?= $pendingOrders ?></p>
        </div>

        <div class="stat-card">
            <h3>Ready for Pickup</h3>
            <p><?= $readyOrders ?></p>
        </div>

    </div>

    <!-- Orders Table -->
    <div class="orders-box">

        <h2>Order History</h2>

        <?php if (empty($orders)): ?>

            <div class="empty">
                <h3>No orders found.</h3>

                <p>You have not placed any food orders yet.</p>

                <a href="menu.php" class="btn">
                    Browse Food Menu
                </a>
            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($orders as $order): ?>

                        <?php
                        $status = strtolower(trim($order['status']));

                        $statusClass = match ($status) {
                            'pending' => 'pending',
                            'processing' => 'processing',
                            'ready', 'ready for pickup' => 'ready',
                            'completed' => 'completed',
                            'cancelled' => 'cancelled',
                            default => ''
                        };
                        ?>

                        <tr>

                            <td>
                                #<?= e($order['id']) ?>
                            </td>

                            <td>
                                GH₵ <?= number_format(
                                    (float)$order['total_amount'], 2
                                ) ?>
                            </td>

                            <td>
                                <span class="status <?= e($statusClass) ?>">
                                    <?= e(ucwords($order['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <?= e(
                                    date(
                                        'd M Y, h:i A',
                                        strtotime($order['created_at'])
                                    )
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

    <a href="menu.php" class="btn">Order More Food</a>

</div>

<footer>
    <p>
        &copy; <?= date('Y') ?>
        Campus Canteen Pre-Order Management System.
        All Rights Reserved.
    </p>
</footer>

</body>
</html>