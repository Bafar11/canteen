<?php
session_start();
require_once 'database.php';

// Protect dashboard
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';
$isStaff = in_array($role, ['admin', 'staff'], true);
$message = '';

$orders = [];
$total_orders = 0;
$pending_count = 0;
$ready_count = 0;
$today_sales = 0;

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['update_status']) && $isStaff) {

    $order_id = (int) ($_POST['order_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';

    $allowed = [
        'Pending',
        'Preparing',
        'Ready for Pickup',
        'Completed',
        'Cancelled'
    ];

    if ($order_id > 0 && in_array($new_status, $allowed, true)) {
        $stmt = $pdo->prepare(
            "UPDATE orders SET status = ? WHERE id = ?"
        );

        $stmt->execute([$new_status, $order_id]);
        $message = "Order #$order_id updated successfully.";
    }
}

// Fetch dashboard information
if ($isStaff) {

    $stmt = $pdo->query("
        SELECT o.id, o.total_amount, o.status,
               o.created_at, u.name AS customer_name
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC
    ");

    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pending_count = (int) $pdo->query("
        SELECT COUNT(*) FROM orders WHERE status = 'Pending'
    ")->fetchColumn();

    $ready_count = (int) $pdo->query("
        SELECT COUNT(*) FROM orders WHERE status = 'Ready for Pickup'
    ")->fetchColumn();

    $total_orders = (int) $pdo->query("
        SELECT COUNT(*) FROM orders
    ")->fetchColumn();

    $today_sales = (float) $pdo->query("
        SELECT COALESCE(SUM(total_amount), 0)
        FROM orders
        WHERE DATE(created_at) = CURDATE()
        AND status != 'Cancelled'
    ")->fetchColumn();

} else {

    $stmt = $pdo->prepare("
        SELECT id, total_amount, status, created_at
        FROM orders
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");

    $stmt->execute([$user_id]);

    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total_orders = count($orders);

    foreach ($orders as $order) {
        if ($order['status'] === 'Pending') {
            $pending_count++;
        }

        if ($order['status'] === 'Ready for Pickup') {
            $ready_count++;
        }
    }
}

// Status badge
function getStatusBadge($status) {
    return match ($status) {
        'Pending' => 'bg-warning text-dark',
        'Preparing' => 'bg-info text-dark',
        'Ready for Pickup' => 'bg-success',
        'Completed' => 'bg-secondary',
        'Cancelled' => 'bg-danger',
        default => 'bg-dark'
    };
}

require_once 'header.php';
?>

<div class="container-fluid py-4">

    <h2 class="fw-bold mb-4">
        <?= $isStaff ? 'Canteen Operations Dashboard' : 'My Pre-Orders' ?>
    </h2>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-cart-check fs-2 text-primary"></i>
                    <h6>Total Orders</h6>
                    <h2><?= $total_orders ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-clock fs-2 text-warning"></i>
                    <h6>Pending Orders</h6>
                    <h2><?= $pending_count ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-check-circle fs-2 text-success"></i>
                    <h6>Ready for Pickup</h6>
                    <h2><?= $ready_count ?></h2>
                </div>
            </div>
        </div>

        <?php if ($isStaff): ?>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-cash-stack fs-2 text-success"></i>
                    <h6>Today's Sales</h6>
                    <h2>GH₵ <?= number_format($today_sales, 2) ?></h2>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- Orders Table -->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Order Management</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>

                        <?php if ($isStaff): ?>
                            <th>Customer</th>
                        <?php endif; ?>

                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>

                        <?php if ($isStaff): ?>
                            <th>Update</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="<?= $isStaff ? 6 : 4 ?>"
                            class="text-center">
                            No orders found.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($orders as $order): ?>
                    <tr>

                        <td>#<?= (int)$order['id'] ?></td>

                        <?php if ($isStaff): ?>
                            <td>
                                <?= htmlspecialchars($order['customer_name'] ?? 'Unknown') ?>
                            </td>
                        <?php endif; ?>

                        <td>
                            GH₵ <?= number_format((float)$order['total_amount'], 2) ?>
                        </td>

                        <td>
                            <span class="badge <?= getStatusBadge($order['status']) ?>">
                                <?= htmlspecialchars($order['status']) ?>
                            </span>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['created_at']) ?>
                        </td>

                        <?php if ($isStaff): ?>
                            <td>
                                <form method="POST" class="d-flex gap-2">

                                    <input type="hidden" name="order_id"
                                           value="<?= (int)$order['id'] ?>">

                                    <select name="status"
                                            class="form-select form-select-sm">

                                        <?php foreach (
                                            ['Pending', 'Preparing',
                                             'Ready for Pickup', 'Completed',
                                             'Cancelled'] as $status
                                        ): ?>
                                            <option value="<?= htmlspecialchars($status) ?>"
                                                <?= $order['status'] === $status ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($status) ?>
                                            </option>
                                        <?php endforeach; ?>

                                    </select>

                                    <button type="submit"
                                            name="update_status"
                                            class="btn btn-primary btn-sm">
                                        Save
                                    </button>

                                </form>
                            </td>
                        <?php endif; ?>

                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>

        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-3 mt-3">

        <div class="col-md-4">
            <a href="index.php" class="btn btn-outline-primary w-100">
                <i class="bi bi-house"></i> Home
            </a>
        </div>

        <div class="col-md-4">
            <a href="menu.php" class="btn btn-outline-success w-100">
                <i class="bi bi-egg-fried"></i> View Menu
            </a>
        </div>

        <div class="col-md-4">
            <a href="orders.php" class="btn btn-outline-dark w-100">
                <i class="bi bi-receipt"></i> Manage Orders
            </a>
        </div>

    </div>

</div>

<?php require_once 'footer.php'; ?>