<?php

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/classes/User.php';

$user = new User($pdo);

$error = "";

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

if (empty($_SESSION['login_token'])) {
    $_SESSION['login_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $token = (string) ($_POST['login_token'] ?? '');

    if (!hash_equals($_SESSION['login_token'], $token)) {

        $error = "Invalid request.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
              || empty($password)) {

        $error = "Please enter valid login details.";

    } else {

        $loggedUser = $user->login($email, $password);

        if ($loggedUser) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $loggedUser['id'];
            $_SESSION['username'] = $loggedUser['username'];
            $_SESSION['role_id'] = $loggedUser['role_id'];

            unset($_SESSION['login_token']);

            header('Location: dashboard.php');
            exit;

        } else {

            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Municipal Library</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <main class="register-page">

        <div class="register-card">

            <h2>Login</h2>

            <p>Welcome back to our Library</p>

            <?php if ($error !== ""): ?>

                <p class="form-error" role="alert">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <form method="POST" action="login.php">

                <input type="hidden"
                       name="login_token"
                       value="<?= htmlspecialchars($_SESSION['login_token']) ?>">

                <label for="email">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="Enter your email"
                       autocomplete="email"
                       required>

                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password"
                       autocomplete="current-password"
                       required>

                <button type="submit">Login</button>

            </form>

            <p>
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

        </div>

    </main>

    <footer>
        <p>Municipal Library | CN5006</p>
    </footer>

</body>
</html>