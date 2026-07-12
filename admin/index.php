<?php
require_once "../config/config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | Laksh CRM</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="login-page">

<div class="login-bg"></div>

<div class="login-wrapper">

<div class="login-card">

<div class="login-logo">

<div class="logo-circle">
L
</div>

<h2>LAKSH CRM</h2>

<p>Admin Panel Login</p>

</div>

<?php

if(isset($_GET['error'])){

echo '<div class="login-alert">';

if($_GET['error']=="wrongpassword"){

echo "❌ Wrong Password";

}

if($_GET['error']=="usernotfound"){

echo "❌ User Not Found";

}

echo '</div>';

}

if(isset($_GET['reset']) && $_GET['reset']=="success"){

echo '<div class="login-success">';

echo "✅ Password Reset Successfully! Please login with your new password.";

echo '</div>';

}
?>


<form action="login.php" method="POST">

<div class="input-group">

<label>Username</label>

<div class="input-box">

<span>👤</span>

<input
type="text"
name="mobile"
placeholder="Enter Username"
required>

</div>

</div>

<div class="input-group">

<label>Password</label>

<div class="input-box">

<span>🔒</span>

<input
type="password"
name="password"
id="password"
placeholder="Enter Password"
required>

<button
type="button"
class="eye-btn"
onclick="togglePassword()">

👁

</button>

</div>

</div>

<div class="login-options">

<label>

<input type="checkbox">

Remember Me

</label>

<a href="forgot-password.php">
    Forgot Password?
</a>

</div>

<button
type="submit"
class="login-btn">

Login

</button>

</form>

<div class="login-footer">

Laksh CRM v1.0

</div>

</div>

</div>

<script>

function togglePassword(){

let input=document.getElementById("password");

if(input.type==="password"){

input.type="text";

}else{

input.type="password";

}

}

</script>

</body>

</html>