<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the current filename to highlight the active menu link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark text-white sidebar collapse min-vh-100 p-3 shadow">
    <div class="position-sticky pt-3">
        
        <!-- Sidebar Brand / Title -->
        <div class="text-center mb-4 pb-2 border-bottom border-secondary">
            <h5 class="text-warning m-0">
                <i class="bi bi-shop me-2"></i>Canteen Portal
            </h5>
            <small class="text-muted">
                <?php echo ucfirst($_SESSION['role'] ?? 'User'); ?> Panel
            </small>
        </div>

        <!-- Navigation Links -->
        <ul class="nav flex-column">
            
            <li class="nav-item mb-2">
                <a href="dashboard.php" class="nav-link text-white rounded <?php echo ($current_page == 'dashboard.php') ? 'bg-primary active' : 'hover-bg'; ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="manage-orders.php" class="nav-link text-white rounded <?php echo ($current_page == 'manage-orders.php') ? 'bg-primary active' : 'hover-bg'; ?>">
                    <i class="bi bi-receipt me-2"></i> Orders
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="manage-foods.php" class="nav-link text-white rounded <?php echo ($current_page == 'manage-foods.php') ? 'bg-primary active' : 'hover-bg'; ?>">
                    <i class="bi bi-egg-fried me-2"></i> Menu Items
                </a>
            </li>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li class="nav-item mb-2">
                <a href="users.php" class="nav-link text-white rounded <?php echo ($current_page == 'users.php') ? 'bg-primary active' : 'hover-bg'; ?>">
                    <i class="bi bi-people me-2"></i> Users
                </a>
            </li>
            <?php endif; ?>

            <li class="nav-item mb-2">
                <a href="settings.php" class="nav-link text-white rounded <?php echo ($current_page == 'settings.php') ? 'bg-primary active' : 'hover-bg'; ?>">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>
            </li>

            <hr class="border-secondary my-3">

            <li class="nav-item">
                <a href="logout.php" class="nav-link text-danger rounded hover-bg-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>

        </ul>
    </div>
</nav>