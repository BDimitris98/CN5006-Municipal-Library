<?php

require_once __DIR__ . '/includes/auth.php';

requireLogin();

$roleId = (int) $_SESSION['role_id'];
$username = $_SESSION['username'];

$roleName = $roleId === 1 ? 'Member' : 'Librarian';

if (empty($_SESSION['logout_token'])) {
    $_SESSION['logout_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Municipal Library</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
        </nav>
    </header>

    <main class="dashboard">

        <h2>
            Welcome, <?= htmlspecialchars($username) ?>
        </h2>

        <p class="role-label">
            <?= htmlspecialchars($roleName) ?> Dashboard
        </p>

        <div class="dashboard-grid">

            <?php if ($roleId === 1): ?>

                <a class="dashboard-card"
                   href="member/books.php">
                    <h3>Book Catalogue</h3>
                    <p>Explore available books.</p>
                </a>

                <a class="dashboard-card"
                   href="member/reservations.php">
                    <h3>My Reservations</h3>
                    <p>View your book reservations.</p>
                </a>

                <a class="dashboard-card"
                   href="member/loans.php">
                    <h3>My Loans</h3>
                    <p>View your borrowed books.</p>
                </a>

            <?php elseif ($roleId === 2): ?>

                <a class="dashboard-card"
                   href="librarian/books.php">
                    <h3>Manage Books</h3>
                    <p>Manage the library catalogue.</p>
                </a>

                <a class="dashboard-card"
                   href="librarian/reservations.php">
                    <h3>Manage Reservations</h3>
                    <p>Review book reservations.</p>
                </a>

                <a class="dashboard-card"
                   href="librarian/loans.php">
                    <h3>Manage Loans</h3>
                    <p>Manage borrowed books.</p>
                </a>

            <?php endif; ?>

        </div>

        <form method="POST" action="logout.php">

            <input type="hidden"
                   name="logout_token"
                   value="<?= htmlspecialchars($_SESSION['logout_token']) ?>">

            <button class="logout-button" type="submit">
                Logout
            </button>

        </form>

    </main>

    <footer>
        <p>Municipal Library | CN5006</p>
    </footer>

</body>
</html>