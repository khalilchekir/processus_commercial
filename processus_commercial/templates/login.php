<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    login_user($_POST['username'], $_POST['password']);
}

// We don't need the full header here, just the basic HTML structure and CSS
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Plasteel Tunisie</title>
    <link href="<?php echo BASE_URL; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <!-- Logo Section -->
        <div class="text-center mb-4">
            <img src="<?php echo BASE_URL; ?>images/logo.png" alt="Plasteel Tunisie Logo" style="max-width: 220px;">
        </div>
        
        <h2 class="text-center">Login</h2>
        <form method="post" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <div class="text-center mt-3">
                <a href="signup.php">Don't have an account? Sign Up</a>
            </div>
        </form>
    </div>
<?php include_once('footer.php'); ?>