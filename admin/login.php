<?php
/**
 * ---------------------------------------------------------------------
 * ADMIN LOGIN (admin/login.php)
 * ---------------------------------------------------------------------
 */
require_once __DIR__ . '/../config/app.php';

if (isAdminLoggedIn()) redirect('/admin/index.php');

$flashError = $_SESSION['admin_login_error'] ?? null;
unset($_SESSION['admin_login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Ambala Restaurant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="/assets/icons/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body style="background: var(--color-primary);">

<div class="flex-center" style="min-height:100vh;">
    <div class="reservation-card" style="max-width:420px; width:100%;">
        <div class="text-center" style="margin-bottom: var(--space-md);">
            <img src="/assets/images/logo.png" alt="Ambala Restaurant logo" style="width:80px;height:auto;margin-bottom:0.5rem;">
            <p style="color: var(--color-gray);">Admin Dashboard Login</p>
        </div>
        <?php if ($flashError): ?><div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($flashError) ?></div><?php endif; ?>

        <form action="/admin/login-process.php" method="POST" novalidate>
            <?php csrfField(); ?>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn--primary btn--full btn--lg">Log In</button>
        </form>
        <p class="text-center" style="margin-top: var(--space-md);"><a href="/index.php" class="btn--ghost">&larr; Back to Website</a></p>
    </div>
</div>
</body>
</html>
