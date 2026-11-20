<?php
session_start();

require_once __DIR__ . '/database.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Initialize shopping cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';

// Add food to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['add_to_cart'])) {

    $foodId = filter_input(INPUT_POST, 'food_id', FILTER_VALIDATE_INT);

    if ($foodId && $foodId > 0) {
        try {
            $check = $pdo->prepare("
                SELECT id, name, price
                FROM food_items
                WHERE id = :id
            ");

            $check->execute([':id' => $foodId]);
            $food = $check->fetch(PDO::FETCH_ASSOC);

            if ($food) {
                $cartKey = (string)$foodId;

                if (isset($_SESSION['cart'][$cartKey])) {
                    $_SESSION['cart'][$cartKey]['quantity']++;
                } else {
                    $_SESSION['cart'][$cartKey] = [
                        'id' => (int)$food['id'],
                        'name' => $food['name'],
                        'price' => (float)$food['price'],
                        'quantity' => 1
                    ];
                }

                $message = "Food added to your cart successfully!";
            } else {
                $message = "Food item not found.";
            }

        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $message = "Unable to add food to cart.";
        }
    }
}

// Get selected category
$categoryId = filter_input(
    INPUT_GET,
    'category',
    FILTER_VALIDATE_INT
);

try {
    // Fetch categories
    $categoryStmt = $pdo->query("
        SELECT id, name
        FROM categories
        ORDER BY name ASC
    ");

    $categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch food items
    $sql = "
        SELECT
            f.id,
            f.name,
            f.description,
            f.price,
            f.image,
            c.name AS category_name
        FROM food_items f
        LEFT JOIN categories c
            ON f.category_id = c.id
    ";

    if ($categoryId && $categoryId > 0) {
        $sql .= " WHERE f.category_id = :category_id";
    }

    $sql .= " ORDER BY f.name ASC";

    $foodStmt = $pdo->prepare($sql);

    if ($categoryId && $categoryId > 0) {
        $foodStmt->execute([
            ':category_id' => $categoryId
        ]);
    } else {
        $foodStmt->execute();
    }

    $foods = $foodStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {
    error_log($ex->getMessage());

    $categories = [];
    $foods = [];

    $error = "Unable to load the food menu. Please check your database.";
}

// Count cart items
$cartCount = 0;

foreach ($_SESSION['cart'] as $item) {
    $cartCount += (int)$item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Food Menu | Campus Canteen</title>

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
            max-width: 1200px;
            margin: 35px auto;
        }

        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #777;
        }

        .message {
            padding: 15px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            padding: 15px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .filter {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 200px;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .food-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            transition: 0.2s;
        }

        .food-card:hover {
            transform: translateY(-5px);
        }

        .food-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
            background: #eee;
        }

        .food-placeholder {
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eee;
            font-size: 65px;
        }

        .food-details {
            padding: 20px;
        }

        .food-details h3 {
            font-size: 21px;
            margin-bottom: 10px;
        }

        .category-name {
            color: #777;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .description {
            color: #666;
            line-height: 1.5;
            min-height: 45px;
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: #16803c;
            margin: 15px 0;
        }

        .add-btn {
            width: 100%;
            padding: 13px;
            border: none;
            background: #151515;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .add-btn:hover {
            background: #444;
        }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            background: white;
            padding: 50px 20px;
            border-radius: 10px;
        }

        .cart-btn {
            display: inline-block;
            background: #f0b429;
            color: #151515;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            background: #151515;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
        }

        @media(max-width: 850px) {
            .food-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 550px) {
            .food-grid {
                grid-template-columns: 1fr;
            }

            nav {
                justify-content: center;
            }

            nav a {
                display: inline-block;
                margin: 5px;
            }

            .heading h1 {
                font-size: 25px;
            }
        }

    </style>

</head>

<body>

<!-- Navigation -->
<nav>

    <h2>Campus Canteen</h2>

    <div>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="categories.php">Categories</a>
        <a href="orders.php">Orders</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="cart.php">
            Cart (<?= $cartCount ?>)
        </a>
    </div>

</nav>

<div class="container">

    <div class="heading">

        <h1>Our Food Menu</h1>

        <p>
            Discover delicious meals and order
            your favourite food today.
        </p>

    </div>

    <?php if ($message): ?>

        <div class="message">
            <?= e($message) ?>
        </div>

    <?php endif; ?>

    <?php if (isset($error)): ?>

        <div class="error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <!-- Category Filter -->
    <div class="filter">

        <div>
            <h3>Browse Food Categories</h3>
        </div>

        <form method="GET" action="menu.php">

            <select name="category"
                    onchange="this.form.submit()">

                <option value="">All Categories</option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int)$category['id'] ?>"
                        <?= ($categoryId == $category['id'])
                            ? 'selected' : '' ?>>

                        <?= e($category['name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </form>

        <a href="cart.php" class="cart-btn">
            View Cart (<?= $cartCount ?>)
        </a>

    </div>

    <!-- Food Items -->
    <div class="food-grid">

        <?php if (empty($foods)): ?>

            <div class="empty">

                <h2>No Food Items Available</h2>

                <p>
                    There are currently no food items
                    in this category.
                </p>

            </div>

        <?php else: ?>

            <?php foreach ($foods as $food): ?>

                <div class="food-card">

                    <?php
                    $imagePath = '';

                    if (!empty($food['image'])) {
                        $filename = basename($food['image']);

                        $imagePath = 'uploads/food/' .
                            rawurlencode($filename);
                    }
                    ?>

                    <?php if ($imagePath): ?>

                        <img
                            src="<?= e($imagePath) ?>"
                            alt="<?= e($food['name']) ?>"
                            class="food-image"
                            onerror="this.style.display='none';
                            this.nextElementSibling.style.display='flex';"
                        >

                        <div class="food-placeholder"
                             style="display:none;">
                            🍽️
                        </div>

                    <?php else: ?>

                        <div class="food-placeholder">
                            🍽️
                        </div>

                    <?php endif; ?>

                    <div class="food-details">

                        <h3>
                            <?= e($food['name']) ?>
                        </h3>

                        <div class="category-name">
                            <?= e($food['category_name'] ?? 'Food') ?>
                        </div>

                        <p class="description">
                            <?= e(
                                $food['description']
                                ?: 'Delicious food prepared for you.'
                            ) ?>
                        </p>

                        <div class="price">
                            GH₵ <?= number_format(
                                (float)$food['price'], 2
                            ) ?>
                        </div>

                        <form method="POST" action="menu.php<?=
                            $categoryId
                                ? '?category=' . (int)$categoryId
                                : ''
                        ?>">

                            <input
                                type="hidden"
                                name="food_id"
                                value="<?= (int)$food['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="add_to_cart"
                                class="add-btn">

                                Add to Cart

                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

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