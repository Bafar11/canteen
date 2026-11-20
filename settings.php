<?php
session_start();
require_once "database.php";   // <-- replace with YOUR original line that creates $pdo

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = '';

try {
    // Get current user
    $stmt = $pdo->prepare("
        SELECT user_id, name, email, password
        FROM users
        WHERE user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die('Unable to load account settings.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';

        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            $message = 'Invalid request. Please try again.';
            $messageType = 'error';
        } else {
            $action = $_POST['action'] ?? '';

            // ----- Update name and email -----
            if ($action === 'profile') {
                $name  = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');

                if ($name === '' || $email === '') {
                    $message = 'Name and email are required.';
                    $messageType = 'error';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $message = 'Enter a valid email address.';
                    $messageType = 'error';
                } else {
                    $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ? LIMIT 1");
                    $check->execute([$email, $user_id]);

                    if ($check->fetch()) {
                        $message = 'That email is already used by another account.';
                        $messageType = 'error';
                    } else {
                        $upd = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE user_id = ?");
                        $upd->execute([$name, $email, $user_id]);

                        $user['name']  = $name;
                        $user['email'] = $email;
                        if (isset($_SESSION['name'])) {
                            $_SESSION['name'] = $name;
                        }
                        $message = 'Profile updated successfully.';
                        $messageType = 'success';
                    }
                }
            }

            // ----- Change password -----
            if ($action === 'password') {
                $current = $_POST['current_password'] ?? '';
                $new     = $_POST['new_password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';

                if (!password_verify($current, $user['password'])) {
                    $message = 'Current password is incorrect.';
                    $messageType = 'error';
                } elseif (strlen($new) < 6) {
                    $message = 'New password must be at least 6 characters.';
                    $messageType = 'error';
                } elseif ($new !== $confirm) {
                    $message = 'New passwords do not match.';
                    $messageType = 'error';
                } else {
                    $hash = password_hash($new, PASSWORD_DEFAULT);
                    $upd = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                    $upd->execute([$hash, $user_id]);

                    $user['password'] = $hash;
                    $message = 'Password changed successfully.';
                    $messageType = 'success';
                }
            }
        }
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    die('Unable to load account settings.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account Settings | Campus Canteen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .settings-box { max-width: 480px; margin: 24px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.15); }
        .settings-box label { display: block; margin-top: 12px; font-weight: bold; }
        .settings-box input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .settings-box button { margin-top: 16px; padding: 10px 18px; cursor: pointer; }
        .msg { max-width: 480px; margin: 16px auto; padding: 10px; border-radius: 6px; }
        .msg.success { background: #d4edda; color: #155724; }
        .msg.error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<?php if ($message !== ''): ?>
    <div class="msg <?= e($messageType) ?>"><?= e($message) ?></div>
<?php endif; ?>

<div class="settings-box">
    <h2>Account Settings</h2>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="action" value="profile">

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= e($user['name']) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($user['email']) ?>" required>

        <button type="submit">Save changes</button>
    </form>
</div>

<div class="settings-box">
    <h2>Change Password</h2>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="action" value="password">

        <label for="current_password">Current password</label>
        <input type="password" id="current_password" name="current_password" required>

        <label for="new_password">New password</label>
        <input type="password" id="new_password" name="new_password" required>

        <label for="confirm_password">Confirm new password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Change password</button>
    </form>
</div>

</body>
</html>