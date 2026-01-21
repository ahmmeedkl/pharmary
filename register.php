<?php
require_once 'php/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        if (registerUser($full_name, $email, $password)) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Registration failed. Email might already exist.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | PharmaCare</title>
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
            <h2>Create Account</h2>
            <?php if ($error): ?>
                <p style="color: var(--accent-color); text-align: center; margin-bottom: 1rem;"><?php echo $error; ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p style="color: var(--primary-color); text-align: center; margin-bottom: 1rem;"><?php echo $success; ?></p>
            <?php endif; ?>
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required placeholder="John Doe">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="name@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Register</button>
            
            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted);">
                Already have an account? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Login here</a>
            </p>
        </form>
    </div>

</body>
</html>
