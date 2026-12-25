<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Industrial Login</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-left">
        <h1>Welcome Back</h1>
        <form action="php/login_process.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account?</p>
        <a href="signup.php">Create Account</a>
    </div>
    <div class="auth-right">
        <div class="glow-circle"></div>
            <h2>INDUSTRIAL CONTROL SYSTEM</h2>
    </div>
</div>
</body>
</html>