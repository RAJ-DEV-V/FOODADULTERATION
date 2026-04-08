<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === $adminUsername && $password === $adminPassword) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: ' . buildRedirect('Admin login successful. You can now remove spam entries.'));
        exit;
    }

    $error = 'Invalid admin username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Campus Connect Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-page">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="login-card shadow-lg">
            <span class="eyebrow">Admin Access</span>
            <h1 class="h3 mt-3 mb-2">Manage directory entries</h1>
            <p class="text-secondary">Use the default admin credentials to remove spam or duplicate submissions.</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="credential-box mt-4">
                <strong>Default credentials</strong>
                <p class="mb-1">Username: <code>admin</code></p>
                <p class="mb-0">Password: <code>campus123</code></p>
            </div>

            <a href="index.php" class="btn btn-link mt-3 px-0">Back to directory</a>
        </div>
    </div>
</body>
</html>
