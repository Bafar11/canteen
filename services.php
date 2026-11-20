<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Services | Campus Canteen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
        }

        .navbar {
            background: #12345a;
        }

        .navbar-brand {
            font-size: 23px;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(135deg, #12345a, #2878bd);
            color: white;
            padding: 65px 20px;
            text-align: center;
        }

        .hero h1 {
            font-weight: bold;
            font-size: 40px;
        }

        .services {
            padding: 60px 15px;
        }

        .service-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            height: 100%;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-7px);
        }

        .service-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .service-card h4 {
            color: #12345a;
            font-weight: bold;
        }

        .service-card p {
            color: #666;
        }

        .btn-custom {
            background: #1769aa;
            color: white;
            border-radius: 6px;
            padding: 10px 20px;
        }

        .btn-custom:hover {
            background: #12345a;
            color: white;
        }

        footer {
            background: #12345a;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            Campus Canteen
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="service.php">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-primary ms-lg-2"
                       href="register.php">Register</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Our Services</h1>

        <p class="lead">
            Discover convenient and reliable campus food services.
        </p>

        <a href="index.php" class="btn btn-light mt-3">
            Explore Food Menu
        </a>
    </div>
</section>

<!-- Services Section -->
<section class="services">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">What We Offer</h2>
            <p class="text-muted">
                Making food ordering easier for students and staff.
            </p>
        </div>

        <div class="row g-4">

            <!-- Service 1 -->
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">🍔</div>
                    <h4>Online Food Ordering</h4>
                    <p>
                        Browse available meals and place your
                        food orders conveniently online.
                    </p>
                    <a href="index.php" class="btn btn-custom">
                        Order Food
                    </a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">📋</div>
                    <h4>Order Management</h4>
                    <p>
                        Keep track of your orders and check
                        their current status.
                    </p>
                    <a href="login.php" class="btn btn-custom">
                        View Orders
                    </a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">💳</div>
                    <h4>Easy Checkout</h4>
                    <p>
                        Proceed through the checkout process
                        to complete your food order.
                    </p>
                    <a href="login.php" class="btn btn-custom">
                        Get Started
                    </a>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">🍕</div>
                    <h4>Food Menu</h4>
                    <p>
                        Explore food categories and view
                        available meals and prices.
                    </p>
                    <a href="index.php" class="btn btn-custom">
                        View Menu
                    </a>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">⏰</div>
                    <h4>Save Time</h4>
                    <p>
                        Order before arriving at the canteen
                        and reduce unnecessary waiting.
                    </p>
                    <a href="register.php" class="btn btn-custom">
                        Register Now
                    </a>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">👨‍💼</div>
                    <h4>Admin Management</h4>
                    <p>
                        Administrators can manage food items,
                        categories and customer orders.
                    </p>
                    <a href="login.php" class="btn btn-custom">
                        Admin Login
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>
        &copy; <?php echo date("Y"); ?>
        Campus Canteen Pre-Order Management System.
        All Rights Reserved.
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>