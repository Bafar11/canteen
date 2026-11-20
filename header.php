<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campus Canteen Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .navbar-brand {
            font-size: 21px;
            font-weight: bold;
        }

        .navbar .nav-link {
            color: white;
            margin-right: 8px;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #ffc107;
        }

        .page-content {
            padding: 25px;
        }
    </style>
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-shop"></i>
            Campus Canteen
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#canteenNavbar"
                aria-controls="canteenNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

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

            <div class="d-flex align-items-center gap-3">

                <span class="navbar-text text-white">
                    <i class="bi bi-person-circle"></i>
                    Welcome,
                    <?= htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8') ?>
                </span>

                <a href="logout.php" class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

            </div>
        </div>
    </div>
</nav>

<!-- Page Content Starts -->
<div class="container-fluid page-content">