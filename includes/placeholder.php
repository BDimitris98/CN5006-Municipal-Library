<?php

require_once __DIR__ . '/auth.php';

if (!isset($requiredRole, $pageTitle)) {
    http_response_code(403);
    exit('Forbidden Action');
}

requireRole($requiredRole);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header>
        <h1>Municipal Library</h1>

        <nav>
            <a href="../dashboard.php">Dashboard</a>
        </nav>
    </header>

    <main class="register-page">

        <div class="register-card">

            <h2><?= htmlspecialchars($pageTitle) ?></h2>

            <p>[Place Holder] To be continued...</p>

            <p>
                <a href="../dashboard.php">
                    Back to Dashboard
                </a>
            </p>

        </div>

    </main>

    <footer>
        <p>Municipal Library | CN5006</p>
    </footer>

</body>
</html>