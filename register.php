<?php

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/classes/User.php';

$user = new User($pdo);

$error = "";
$success = $_SESSION['registration_success'] ?? false;

unset($_SESSION['registration_success']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Reads a text field from the submitted form.
 */
function postText(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim(postText('username'));
    $email = trim(postText('email'));
    $password = postText('password');
    $role = postText('role_id');
    $code = trim(postText('registration_code'));

    // Registration codes checked on the server
    $codes = [
        1 => 'MEMB2026',
        2 => 'LIBR2026'
    ];

    if (!hash_equals(
        $_SESSION['csrf_token'],
        postText('csrf_token')
    )) {
        $error = "Invalid request.";

    } elseif (!preg_match('/^[a-zA-Z0-9_]{5,20}$/', $username)) {
        $error = "Username must contain 5-20 letters, numbers or underscores.";

    } elseif (strlen($email) > 255 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";

    } elseif (mb_strlen($password, 'UTF-8') < 8 ||
        strlen($password) > 72) {
        $error = "Password must have at least 8 characters and at most 72 bytes.";

    } elseif (!in_array($role, ['1', '2'], true)) {
        $error = "Please select a valid role.";

    } elseif ($code !== $codes[(int) $role]) {
        $error = "Invalid registration code.";

    } else {

        try {
            if ($user->register(
                $username,
                $email,
                $password,
                (int) $role
            )) {
                $_SESSION['registration_success'] = true;
                unset($_SESSION['csrf_token']);

                header('Location: register.php');
                exit;
            }

            $error = "Registration failed.";

        } catch (PDOException $e) {

            if (($e->errorInfo[1] ?? null) == 1062) {
                $error = "Username or email already exists.";
            } else {
                $error = "Registration failed. Please try again.";
            }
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

    <title>Register | Municipal Library</title>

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

            <h2>Create an Account</h2>

            <p>Join our Municipal Library</p>

            <?php if ($error !== ""): ?>
                <p class="form-error" role="alert">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <?php if ($success): ?>
                <p class="form-success" role="status">
                    Registration successful!
                </p>
            <?php endif; ?>

            <p id="client-error"
               class="form-error"
               role="alert"
               hidden></p>

            <form method="POST"
                  action="register.php"
                  id="registerForm">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <label for="username">Username</label>

                <input type="text"
                       id="username"
                       name="username"
                       placeholder="Enter your username"
                       minlength="5"
                       maxlength="20"
                       pattern="[a-zA-Z0-9_]{5,20}"
                       autocomplete="username"
                       required>

                <label for="email">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="Enter your email"
                       maxlength="255"
                       autocomplete="email"
                       required>

                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="At least 8 characters"
                       minlength="8"
                       autocomplete="new-password"
                       required>

                <label for="role_id">Select Role</label>

                <select id="role_id"
                        name="role_id"
                        required>

                    <option value="">Select your role</option>
                    <option value="1">Member</option>
                    <option value="2">Librarian</option>

                </select>

                <label for="registration_code">
                    Registration Code
                </label>

                <input type="password"
                       id="registration_code"
                       name="registration_code"
                       placeholder="Enter registration code"
                       required>

                <button type="submit">
                    Register
                </button>

            </form>

            <p>
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </div>

    </main>

    <footer>
        <p>Municipal Library | CN5006</p>
    </footer>

    <script src="js/validation.js"></script>

</body>
</html>