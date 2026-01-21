<?php
require_once 'php/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if (loginUser($email, $password)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | PharmaCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: var(--bg-color);">
    
    <div class="auth-container">
        <form class="auth-form" method="POST">
            <div style="text-align: center; margin-bottom: 2rem;">
                <a href="index.php" class="logo" style="justify-content: center;">
                    <i class="fas fa-hand-holding-medical"></i>
                    <span>PharmaCare</span>
                </a>
            </div>
            <h2>Welcome Back</h2>
            <?php if ($error): ?>
                <p style="color: var(--accent-color); text-align: center; margin-bottom: 1rem;"><?php echo $error; ?></p>
            <?php endif; ?>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="name@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Login</button>
            
            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
                Don't have an account? <a href="register.php" style="color: var(--primary-color); font-weight: 600;">Register here</a>
            </p>
        </form>
    </div>

</body>
</html>
