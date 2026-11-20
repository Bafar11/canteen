<?php
require_once "database.php";

// Change this to the canteen's WhatsApp number.
// Ghana format: 233 followed by the number without the first zero.
$whatsappNumber = "233549886305";

$foods = [];
$categories = [];
$dbError = "";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Resolve existing food image paths.
function foodImage($image) {
    $fallback = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=85';

    if (!$image) {
        return $fallback;
    }

    if (filter_var($image, FILTER_VALIDATE_URL)) {
        return $image;
    }

    $image = ltrim(str_replace('\\', '/', $image), '/');

    $paths = [
        $image,
        'uploads/' . $image,
        'assets/images/' . $image,
        'images/' . $image
    ];

    foreach ($paths as $path) {
        if (is_file(__DIR__ . '/' . $path)) {
            return $path;
        }
    }

    return $fallback;
}

try {
    // Get categories.
    $categoryQuery = $pdo->query(
        "SELECT category_id, category_name
         FROM categories
         ORDER BY category_name ASC"
    );

    $categories = $categoryQuery->fetchAll();

    // Get available food items.
    $foodQuery = $pdo->query(
        "SELECT
            f.id,
            f.name,
            f.price,
            f.description,
            f.image,
            f.category_id,
            f.quantity,
            f.is_available,
            c.category_name
         FROM food_items f
         LEFT JOIN categories c
            ON f.category_id = c.category_id
         WHERE f.is_available = 1
           AND (f.quantity IS NULL OR f.quantity > 0)
         ORDER BY f.id DESC"
    );

    $foods = $foodQuery->fetchAll();

} catch (PDOException $ex) {
    $dbError = 'Unable to load the menu. Please check your database tables and columns.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Campus Canteen | Order Your Favourite Meals</title>

<meta name="description"
content="Order delicious meals from Campus Canteen. Browse our menu and pre-order your favourite food.">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
rel="stylesheet">

<style>
:root {
    --primary: #087dcc;
    --dark: #101827;
    --gold: #ffc329;
    --light: #f5f7fb;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--light);
    color: #222;
    overflow-x: hidden;
}

html {
    scroll-behavior: smooth;
}

.navbar {
    background: var(--primary);
    padding: 15px 0;
    box-shadow: 0 3px 15px rgba(0,0,0,.12);
}

.navbar-brand {
    color: white !important;
    font-size: 23px;
    font-weight: 800;
}

.nav-link {
    color: white !important;
    font-weight: 500;
    margin-left: 12px;
}

.nav-link:hover {
    color: var(--gold) !important;
}

.cart-nav {
    background: var(--gold);
    color: #171717;
    border: none;
    border-radius: 30px;
    padding: 9px 17px;
    font-weight: 700;
}

.hero {
    min-height: 510px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    padding: 80px 20px;

    background:
    linear-gradient(rgba(8,17,38,.85), rgba(8,17,38,.85)),
    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1800&q=85')
    center/cover no-repeat;
}

.hero-content {
    max-width: 800px;
    animation: appear 1s ease;
}

.hero h1 {
    font-size: clamp(35px, 5vw, 57px);
    font-weight: 800;
    margin-bottom: 20px;
}

.hero p {
    font-size: 17px;
    line-height: 1.8;
    color: #e2e8f0;
}

.btn-gold {
    display: inline-block;
    background: var(--gold);
    color: #171717;
    border-radius: 30px;
    padding: 14px 30px;
    font-weight: 700;
    text-decoration: none;
    border: none;
    transition: .3s;
}

.btn-gold:hover {
    background: white;
    color: var(--dark);
    transform: translateY(-3px);
}

.section-padding {
    padding: 75px 0;
}

.section-title {
    text-align: center;
    margin-bottom: 40px;
}

.section-title h2 {
    font-weight: 800;
    color: var(--primary);
}

.section-title p {
    color: #777;
}

.feature-box {
    background: white;
    padding: 28px 15px;
    text-align: center;
    border-radius: 15px;
    height: 100%;
    box-shadow: 0 5px 20px rgba(0,0,0,.05);
    transition: .3s;
}

.feature-box:hover {
    transform: translateY(-7px);
}

.feature-box i {
    font-size: 32px;
    color: var(--primary);
    margin-bottom: 15px;
}

.category-btn {
    border: 1px solid #ddd;
    padding: 10px 20px;
    border-radius: 30px;
    background: white;
    margin: 5px;
    font-weight: 600;
    transition: .3s;
}

.category-btn.active,
.category-btn:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

.food-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 5px 25px rgba(0,0,0,.07);
    transition: .3s;
}

.food-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,.13);
}

.food-image {
    width: 100%;
    height: 210px;
    object-fit: cover;
    transition: .4s;
}

.food-card:hover .food-image {
    transform: scale(1.04);
}

.food-image-wrap {
    overflow: hidden;
    position: relative;
}

.food-category {
    position: absolute;
    top: 12px;
    left: 12px;
    background: var(--gold);
    color: #171717;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 11px;
    font-weight: 700;
}

.food-info {
    padding: 20px;
}

.food-info h5 {
    font-weight: 700;
}

.food-description {
    color: #777;
    font-size: 13px;
    min-height: 40px;
}

.food-price {
    font-size: 19px;
    color: var(--primary);
    font-weight: 800;
}

.add-btn {
    width: 100%;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 9px;
    padding: 11px;
    font-weight: 600;
    transition: .3s;
}

.add-btn:hover {
    background: var(--dark);
}

.offer-section {
    background: var(--dark);
    color: white;
    border-radius: 20px;
    padding: 45px;
}

.offer-section h2 {
    font-weight: 800;
}

.offer-section span {
    color: var(--gold);
}

.steps-box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    height: 100%;
}

.steps-box i {
    font-size: 35px;
    color: var(--primary);
    margin-bottom: 15px;
}

.about-section {
    background: white;
}

.contact-box {
    background: var(--dark);
    color: white;
    padding: 50px 25px;
    border-radius: 20px;
    text-align: center;
}

.contact-box h2 {
    font-weight: 800;
}

footer {
    background: #09111f;
    color: white;
    padding: 45px 0 20px;
}

footer a {
    color: #ddd;
    text-decoration: none;
    margin: 0 8px;
}

footer a:hover {
    color: var(--gold);
}

.social-links {
    margin: 20px 0;
}

.social-links a {
    font-size: 21px;
    margin: 0 12px;
}

.search-box {
    max-width: 450px;
    margin: 0 auto 25px;
}

.search-box input {
    border-radius: 30px;
    padding: 13px 20px;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    border-bottom: 1px solid #eee;
    padding: 13px 0;
}

.qty-btn {
    border: none;
    padding: 3px 10px;
    background: #e8f2fa;
    border-radius: 5px;
}

#cartModal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.6);
    z-index: 2000;
    display: none;
    justify-content: center;
    align-items: center;
    padding: 15px;
}

.cart-content {
    background: white;
    width: 100%;
    max-width: 480px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 15px;
    padding: 25px;
}

@keyframes appear {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}

@media(max-width:768px) {
    .hero { min-height: 430px; }
    .hero p { font-size: 14px; }
    .section-padding { padding: 50px 0; }
    .offer-section { padding: 30px 20px; }
    .food-image { height: 190px; }
}
</style>
</head>

<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
<div class="container">

<a class="navbar-brand" href="index.php">
    <i class="fas fa-utensils"></i> Campus Canteen
</a>

<button class="navbar-toggler" type="button"
data-bs-toggle="collapse" data-bs-target="#mainNav">
    <span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="mainNav">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#menu">Menu</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="services.php">Services</a>
</li>

<li class="nav-item">
<a class="nav-link" href="orders.php">Orders</a>
</li>

<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>

<li class="nav-item ms-lg-3 mt-2 mt-lg-0">
<button class="cart-nav" onclick="openCart()">
<i class="fas fa-shopping-cart"></i>
Cart (<span id="cartCount">0</span>)
</button>
</li>

</ul>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="hero-content">

<h1>Welcome to Campus Canteen</h1>

<p>
Enjoy delicious meals without waiting in long queues.
Browse our menu and pre-order your favourite food
conveniently from your phone or computer.
</p>

<a href="#menu" class="btn-gold mt-3">
<i class="fas fa-utensils"></i>
Explore Our Menu
</a>

</div>
</section>

<!-- FEATURES -->
<section class="section-padding">
<div class="container">

<div class="section-title">
<h2>Why Choose Us?</h2>
<p>Making campus dining easier and more convenient.</p>
</div>

<div class="row g-4">

<div class="col-md-4">
<div class="feature-box">
<i class="fas fa-clock"></i>
<h5>Save Time</h5>
<p>Pre-order your meals and avoid long queues.</p>
</div>
</div>

<div class="col-md-4">
<div class="feature-box">
<i class="fas fa-bowl-food"></i>
<h5>Fresh Meals</h5>
<p>Enjoy delicious and freshly prepared meals.</p>
</div>
</div>

<div class="col-md-4">
<div class="feature-box">
<i class="fas fa-mobile-screen-button"></i>
<h5>Easy Ordering</h5>
<p>Order conveniently using your phone or computer.</p>
</div>
</div>

</div>
</div>
</section>

<!-- SPECIAL OFFER -->
<section class="container mb-5">
<div class="offer-section">
<div class="row align-items-center">

<div class="col-md-8">
<h2>Hungry? Let's Get You <span>Fed!</span></h2>
<p class="mb-0">
Explore our menu and order your favourite campus meals today.
</p>
</div>

<div class="col-md-4 text-md-end mt-4 mt-md-0">
<a href="#menu" class="btn-gold">
Order Your Meal <i class="fas fa-arrow-right"></i>
</a>
</div>

</div>
</div>
</section>

<!-- FOOD MENU -->
<section class="section-padding" id="menu">
<div class="container">

<div class="section-title">
<h2>Our Delicious Menu</h2>
<p>Choose your favourite meals and add them to your cart.</p>
</div>

<?php if ($dbError): ?>
<div class="alert alert-danger text-center">
<?= e($dbError) ?>
</div>
<?php endif; ?>

<div class="search-box">
<input type="text" id="foodSearch"
class="form-control"
placeholder="Search for food...">
</div>

<!-- CATEGORY FILTERS -->
<div class="text-center mb-4">

<button class="category-btn active"
data-filter="all">
All Meals
</button>

<?php foreach ($categories as $category): ?>
<button class="category-btn"
data-filter="<?= e($category['category_id']) ?>">
<?= e($category['category_name']) ?>
</button>
<?php endforeach; ?>

</div>

<div class="row g-4" id="foodContainer">

<?php if (empty($foods) && !$dbError): ?>

<div class="col-12 text-center py-5">
<i class="fas fa-bowl-food fa-3x text-secondary mb-3"></i>
<h4>No food items are available yet.</h4>
<p>Please check back later.</p>
</div>

<?php endif; ?>

<?php foreach ($foods as $food): ?>

<div class="col-sm-6 col-lg-4 food-item"
data-category="<?= e($food['category_id']) ?>">

<div class="food-card">

<div class="food-image-wrap">

<img
src="<?= e(foodImage($food['image'])) ?>"
class="food-image"
alt="<?= e($food['name']) ?>"
loading="lazy"
onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=85';">

<span class="food-category">
<?= e($food['category_name'] ?? 'Food') ?>
</span>

</div>

<div class="food-info">

<h5><?= e($food['name']) ?></h5>

<p class="food-description">
<?= e($food['description'] ?: 'Delicious freshly prepared meal.') ?>
</p>

<div class="d-flex justify-content-between align-items-center mb-3">

<span class="food-price">
GH₵<?= number_format((float)$food['price'], 2) ?>
</span>

<span class="text-muted small">
<i class="fas fa-check-circle text-success"></i>
Available
</span>

</div>

<button class="add-btn"
data-add
data-id="<?= (int)$food['id'] ?>"
data-name="<?= e($food['name']) ?>"
data-price="<?= e($food['price']) ?>">

<i class="fas fa-cart-plus"></i>
Add to Cart

</button>

</div>
</div>
</div>

<?php endforeach; ?>

</div>

<div id="noResults" class="text-center mt-4" style="display:none;">
<h5>No matching food found.</h5>
</div>

</div>
</section>

<!-- HOW IT WORKS -->
<section class="section-padding about-section">
<div class="container">

<div class="section-title">
<h2>How It Works</h2>
<p>Getting your favourite food is easy.</p>
</div>

<div class="row g-4">

<div class="col-md-3">
<div class="steps-box">
<i class="fas fa-search"></i>
<h5>1. Browse</h5>
<p>Explore our delicious food menu.</p>
</div>
</div>

<div class="col-md-3">
<div class="steps-box">
<i class="fas fa-cart-shopping"></i>
<h5>2. Select</h5>
<p>Add your favourite meals to your cart.</p>
</div>
</div>

<div class="col-md-3">
<div class="steps-box">
<i class="fas fa-paper-plane"></i>
<h5>3. Order</h5>
<p>Send your order through WhatsApp.</p>
</div>
</div>

<div class="col-md-3">
<div class="steps-box">
<i class="fas fa-utensils"></i>
<h5>4. Enjoy</h5>
<p>Collect your delicious meal.</p>
</div>
</div>

</div>
</div>
</section>

<!-- ABOUT -->
<section class="section-padding">
<div class="container">
<div class="row align-items-center g-5">

<div class="col-md-6">
<img
src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=900&q=85"
class="img-fluid rounded-4 shadow"
alt="Campus dining">
</div>

<div class="col-md-6">
<h2 class="fw-bold mb-3">About Campus Canteen</h2>

<p class="text-secondary">
Campus Canteen is designed to make food ordering
easier for students and the campus community.
</p>

<p class="text-secondary">
Our pre-order system helps customers browse meals,
select their favourites and place orders conveniently.
</p>

<a href="about.php" class="btn-gold">
Learn More
</a>
</div>

</div>
</div>
</section>

<!-- CONTACT -->
<section class="container mb-5">
<div class="contact-box">

<h2>Ready to Order?</h2>

<p>
Your favourite campus meals are just a few clicks away.
</p>

<a href="#menu" class="btn-gold mt-3">
Explore Food Menu
</a>

</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container text-center">

<h4 class="fw-bold">
<i class="fas fa-utensils"></i>
Campus Canteen
</h4>

<p class="text-secondary">
Delicious meals. Easy ordering. Less waiting.
</p>

<div class="mb-3">
<a href="index.php">Home</a>
<a href="#menu">Menu</a>
<a href="about.php">About</a>
<a href="services.php">Services</a>
<a href="orders.php">Orders</a>
<a href="login.php">Login</a>
</div>

<div class="social-links">
<a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
<a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
<a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
<a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
</div>

<hr class="border-secondary">

<p class="small text-secondary">
&copy; <?= date('Y') ?> Campus Canteen.
All Rights Reserved.
</p>

</div>
</footer>

<!-- SHOPPING CART MODAL -->
<div id="cartModal">

<div class="cart-content">

<div class="d-flex justify-content-between align-items-center mb-3">

<h4 class="fw-bold">
<i class="fas fa-shopping-cart text-primary"></i>
Your Cart
</h4>

<button class="btn-close" onclick="closeCart()"></button>

</div>

<div id="cartItems">
<p class="text-center text-muted">Your cart is empty.</p>
</div>

<hr>

<div class="d-flex justify-content-between mb-3">
<strong>Total:</strong>
<strong class="text-primary" id="cartTotal">GH₵0.00</strong>
</div>

<button class="btn btn-success w-100 py-3"
onclick="checkout()">
<i class="fab fa-whatsapp"></i>
Order Through WhatsApp
</button>

<button class="btn btn-outline-secondary w-100 mt-2"
onclick="closeCart()">
Continue Shopping
</button>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// SHOPPING CART
let cart = [];

function openCart() {
    document.getElementById('cartModal').style.display = 'flex';
}

function closeCart() {
    document.getElementById('cartModal').style.display = 'none';
}

function addToCart(id, name, price) {

    const existing = cart.find(item => item.id === id);

    if (existing) {
        existing.quantity++;
    } else {
        cart.push({
            id,
            name,
            price,
            quantity: 1
        });
    }

    updateCart();

    const count = document.getElementById('cartCount');
    count.parentElement.style.transform = 'scale(1.1)';

    setTimeout(() => {
        count.parentElement.style.transform = 'scale(1)';
    }, 200);
}

function changeQuantity(id, amount) {

    const item = cart.find(item => item.id === id);

    if (!item) return;

    item.quantity += amount;

    if (item.quantity <= 0) {
        cart = cart.filter(item => item.id !== id);
    }

    updateCart();
}

function updateCart() {

    const container = document.getElementById('cartItems');

    const count = cart.reduce(
        (total, item) => total + item.quantity, 0
    );

    const total = cart.reduce(
        (sum, item) => sum + item.price * item.quantity, 0
    );

    document.getElementById('cartCount').textContent = count;

    document.getElementById('cartTotal').textContent =
        'GH₵' + total.toFixed(2);

    if (cart.length === 0) {
        container.innerHTML =
            '<p class="text-center text-muted">Your cart is empty.</p>';
        return;
    }

    container.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div>
                <strong>${escapeHTML(item.name)}</strong>
                <div class="small text-muted">
                    GH₵${item.price.toFixed(2)} each
                </div>
            </div>

            <div class="text-end">
                <button class="qty-btn"
                onclick="changeQuantity(${item.id}, -1)">-</button>

                <strong class="mx-2">${item.quantity}</strong>

                <button class="qty-btn"
                onclick="changeQuantity(${item.id}, 1)">+</button>
            </div>
        </div>
    `).join('');
}

// Protect cart rendering from HTML injection.
function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

// ADD FOOD BUTTONS
document.querySelectorAll('[data-add]').forEach(button => {

    button.addEventListener('click', function() {

        addToCart(
            Number(this.dataset.id),
            this.dataset.name,
            Number(this.dataset.price)
        );

        const oldText = this.innerHTML;

        this.innerHTML = '<i class="fas fa-check"></i> Added!';

        setTimeout(() => {
            this.innerHTML = oldText;
        }, 900);
    });

});

// CHECKOUT THROUGH WHATSAPP
function checkout() {

    if (cart.length === 0) {
        alert('Please add food items to your cart first.');
        return;
    }

    const phone = <?= json_encode($whatsappNumber) ?>;

    if (!/^233\d{9}$/.test(phone)) {
        alert('Please configure the canteen WhatsApp number in index.php first.');
        return;
    }

    let message = 'Hello Campus Canteen! I want to place a food pre-order:\n\n';

    cart.forEach(item => {
        message +=
            item.name + ' x ' + item.quantity +
            ' = GH₵' +
            (item.price * item.quantity).toFixed(2) + '\n';
    });

    const total = cart.reduce(
        (sum, item) => sum + item.price * item.quantity, 0
    );

    message += '\nTotal: GH₵' + total.toFixed(2);

    message += '\n\nPlease confirm my order.';

    const url =
        'https://wa.me/' + phone +
        '?text=' + encodeURIComponent(message);

    window.open(url, '_blank');
}

// SEARCH FOOD
document.getElementById('foodSearch').addEventListener('input', filterFood);

// CATEGORY FILTER
let selectedCategory = 'all';

document.querySelectorAll('.category-btn').forEach(button => {

    button.addEventListener('click', function() {

        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        this.classList.add('active');

        selectedCategory = this.dataset.filter;

        filterFood();
    });

});

function filterFood() {

    const search = document.getElementById('foodSearch')
        .value.toLowerCase().trim();

    let visible = 0;

    document.querySelectorAll('.food-item').forEach(item => {

        const name = item.querySelector('h5').textContent.toLowerCase();

        const description = item.querySelector('.food-description')
            .textContent.toLowerCase();

        const category = item.dataset.category;

        const matchesSearch =
            name.includes(search) || description.includes(search);

        const matchesCategory =
            selectedCategory === 'all' ||
            category === selectedCategory;

        const show = matchesSearch && matchesCategory;

        item.style.display = show ? '' : 'none';

        if (show) visible++;
    });

    document.getElementById('noResults').style.display =
        visible === 0 ? 'block' : 'none';
}

// CLOSE CART WHEN CLICKING OUTSIDE
document.getElementById('cartModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCart();
    }
});

</script>

</body>
</html>