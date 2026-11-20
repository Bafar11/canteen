<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">

        <!-- Website Logo / Name -->
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shop"></i>
            Campus Canteen
        </a>

        <!-- Mobile Menu Button -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#canteenNavbar"
                aria-controls="canteenNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="canteenNavbar">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>"
                       href="index.php">
                        <i class="bi bi-house"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'about.php' ? 'active' : '' ?>"
                       href="about.php">
                        <i class="bi bi-info-circle"></i> About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'services.php' ? 'active' : '' ?>"
                       href="services.php">
                        <i class="bi bi-grid"></i> Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'menu.php' ? 'active' : '' ?>"
                       href="menu.php">
                        <i class="bi bi-egg-fried"></i> Menu
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'categories.php' ? 'active' : '' ?>"
                       href="categories.php">
                        <i class="bi bi-list"></i> Categories
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'orders.php' ? 'active' : '' ?>"
                       href="orders.php">
                        <i class="bi bi-cart"></i> Orders
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage == 'settings.php' ? 'active' : '' ?>"
                       href="settings.php">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </li>

            </ul>

            <!-- Right Side -->
            <div class="d-flex align-items-center gap-3">

                <span class="navbar-text text-white">
                    <i class="bi bi-person-circle"></i>
                    Welcome,
                    <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
                </span>

                <!-- Logout Button -->
                <a href="logout.php" class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

            </div>
        </div>
    </div>
</nav>