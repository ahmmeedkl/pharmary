<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCare | Your Online Pharmacy</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">
            <i class="fas fa-hand-holding-medical"></i>
            <span>PharmaCare</span>
        </a>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="medicines.php">Medicines</a>
            <a href="offers.php">Offers</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div class="nav-actions">
            <div class="language-switch">
                <button onclick="setLanguage('en')">EN</button>
                <button onclick="setLanguage('ar')">AR</button>
            </div>
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count">0</span>
            </a>
            <?php if (isLoggedIn()): ?>
                <div class="user-menu">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['user_name']; ?></span>
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php">Dashboard</a>
                    <?php endif; ?>
                    <a href="php/logout.php">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </header>
