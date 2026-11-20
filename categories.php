<?php
session_start();
require_once "database".php';   // <-- replace with YOUR original line that creates $pdo

// Change this if your table has a different name (see phpMyAdmin)
$table = "categories";

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$categories = [];
$error = "";

try {
    $stmt = $pdo->query("SELECT * FROM `$table` ORDER BY 1 ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = "Unable to load categories. Please try again later.";
    // Uncomment the next line to see the real error while fixing, then remove it:
    // $error .= " (". $ex->getMessage() . ")";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Food Categories | Campus Canteen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .page-wrap { max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        .page-wrap h1, .page-wrap .sub { text-align: center; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin: 16px 0; }
        .cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; margin-top: 20px; }
        .cat-card { background: #fff; padding: 18px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.15); text-align: center; }
        .cat-card h3 { margin: 0 0 8px; }
        .cat-card a { display: inline-block; margin-top: 12px; padding: 8px 14px; background: #2c3e50; color: #fff; border-radius: 6px; text-decoration: none; }
        .empty-box { text-align: center; padding: 30px; background: #fff; border-radius: 8px; margin-top: 20px; }
    </style>
</head>
<body>

<?php if (file_exists("navbar.php")) { "navbar.php"; } ?>

<div class="page-wrap">
    <h1>Food Categories</h1>
    <p class="sub">Explore our different food categories and choose your favourite meals.</p>

    <?php if ($error !== ''): ?>
        <div class="alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($error === '' && empty($categories)): ?>
        <div class="empty-box">
            <h3>No Categories Available</h3>
            <p>Food categories have not been added yet. Please check again later.</p>
        </div>
    <?php elseif (!empty($categories)): ?>
        <div class="cat-grid">
            <?php foreach ($categories as $row):
                $id   = $row['category_id'] ?? $row['id'] ?? '';
                $name = $row['name'] ?? $row['category_name'] ?? $row['title'] ?? 'Unnamed category';
                $desc = $row['description'] ?? '';
            ?>
                <div class="cat-card">
                    <h3><?= e($name) ?></h3>
                    <?php if ($desc !== ''): ?>
                        <p><?= e($desc) ?></p>
                    <?php endif; ?>
                    <a href="menu.php?category=<?= urlencode((string) $id) ?>">View meals</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<footer style="text-align:center; padding:16px; margin-top:30px; background:#2c3e50; color:#fff;">
    &copy; 2026 Campus Canteen Pre-Order Management System. All Rights Reserved.
</footer>

</body>
</html>