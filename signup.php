<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Industrial Signup</title>
<link rel="stylesheet" href="css/global.css">
<link rel="stylesheet" href="css/auth.css">
</head>
<body>
<div class="auth-container">
<div class="auth-left">
<h1>Create Account</h1>
<form action="php/signup_process.php" method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" 
required>
<button type="submit">Sign Up</button>
</form>
<p>Already have an account?</p>
<a href="login.php">Login</a>
</div>
<div class="auth-right">
<div class="glow-circle"></div>
<h2>WAREHOUSE MONITORING SYSTEM</h2>
</div>
</div>
</body>
</html>