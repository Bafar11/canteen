<?php
require_once "database.php";
require_once "auth.php";

$error = " ";
$email = " ";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ??  " ");
    $password = $_POST["password"] ?? " ";

    if (!verifyCsrfToken()) {
        $error = "Invalid form submission. Refresh the page.";
    } else {

        $stmt = $pdo->prepare(
            "SELECT user_id, name, email, password, role
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["role"] = $user["role"];

            // Rotate the CSRF token after login
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

            header("Location: index.php");
            exit;

        } else {
            $error = "Incorrect email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Student Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow border-0">

                <div class="card-body p-4">

                    <h2 class="text-center fw-bold">
                        Student Login
                    </h2>

                    <p class="text-center text-muted">
                        Campus Canteen
                    </p>

                    <?php if (isset($_GET["registered"])): ?>
                        <div class="alert alert-success">
                            Registration successful. Please log in.
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= escape($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape($_SESSION["csrf_token"]) ?>">

                        <div class="mb-3">
                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="<?= escape($email) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <p class="text-center mt-3">
                        New student?
                        <a href="register.php">Create an account</a>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>