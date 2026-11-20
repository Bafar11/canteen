<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Campus Canteen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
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
            padding: 75px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .about-section {
            padding: 60px 15px;
        }

        .about-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            height: 100%;
        }

        .about-card h3 {
            color: #12345a;
            font-weight: bold;
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        footer {
            background: #12345a;
            color: white;
            padding: 22px;
            text-align: center;
            margin-top: 40px;
        }

        footer p {
            margin: 0;
        }
    </style>
</head>

<body>

<!-- Navigation -->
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
                    <a class="nav-link active" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="service.php">Services</a>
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
        <h1>About Our Canteen</h1>

        <p class="lead mt-3">
            Making campus food ordering easier, faster and more convenient.
        </p>

        <a href="index.php" class="btn btn-light mt-3">
            Explore Food Menu
        </a>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Who We Are</h2>

            <p class="text-muted">
                Your trusted Campus Canteen Pre-Order Management System.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="about-card text-center">
                    <div class="feature-icon">🍔</div>
                    <h3>Our Mission</h3>
                    <p>
                        To make food ordering simple and convenient
                        for students and staff on campus.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card text-center">
                    <div class="feature-icon">🎯</div>
                    <h3>Our Vision</h3>
                    <p>
                        To provide a modern digital canteen system
                        that reduces queues and saves time.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card text-center">
                    <div class="feature-icon">⚡</div>
                    <h3>Our Services</h3>
                    <p>
                        Browse available meals, place orders online
                        and enjoy convenient food collection.
                    </p>
                </div>
            </div>

        </div>

        <div class="about-card mt-5">
            <h3>Why Choose Campus Canteen?</h3>

            <p>
                Our system helps students order their favourite
                meals before arriving at the canteen.
            </p>

            <ul>
                <li>Easy online food ordering.</li>
                <li>View available food items.</li>
                <li>Save time and reduce queues.</li>
                <li>Convenient order management.</li>
                <li>Simple and user-friendly interface.</li>
            </ul>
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