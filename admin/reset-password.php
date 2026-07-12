<?php

require_once "../config/config.php";

if (!isset($_SESSION['otp_verified']) || !isset($_SESSION['reset_email'])) {
    header("Location: forgot-password.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (($passwordError=passwordValidationError($password)) !== '') {

        $error = $passwordError;

    } elseif ($password != $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        $email = $_SESSION['reset_email'];

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hash, $email);

        if ($stmt->execute()) {

            $delete = $conn->prepare("DELETE FROM password_resets WHERE email=?");
            $delete->bind_param("s", $email);
            $delete->execute();

            unset($_SESSION['otp_verified']);
            unset($_SESSION['reset_email']);

header("Location: index.php?reset=success");            exit;

        } else {

            $error = "Something went wrong.";

        }

    }

}

include "../includes/header.php";

?>

<style>

body{
    margin:0;
    background:#f4f7fb;
    font-family:'Poppins',sans-serif;
}

.auth-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

.auth-card{
    width:100%;
    max-width:480px;
    background:#fff;
    border-radius:18px;
    padding:40px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.auth-logo{
    width:75px;
    height:75px;
    background:#2563eb;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    font-weight:700;
    margin:0 auto 20px;
}

.auth-card h2{
    text-align:center;
    margin:0;
    color:#1e293b;
}

.auth-card p{
    text-align:center;
    color:#64748b;
    margin:10px 0 30px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.form-control{
    width:100%;
    height:52px;
    border:1px solid #dbe2ea;
    border-radius:10px;
    padding:0 15px;
    font-size:16px;
    box-sizing:border-box;
}

.form-control:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 0 4px rgba(37,99,235,.12);
}

.btn-primary{
    width:100%;
    height:52px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}

.btn-primary:hover{
    background:#1d4ed8;
}

.error-box{
    background:#fee2e2;
    color:#b91c1c;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
}

</style>

<div class="auth-wrapper">

<div class="auth-card">

<div class="auth-logo">
L
</div>

<h2>Reset Password</h2>

<p>Create your new password.</p>

<?php if(isset($error)){ ?>

<div class="error-box">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="form-group">
<label>New Password</label>
<input
type="password"
name="password"
class="form-control"
required>
</div>

<div class="form-group">
<label>Confirm Password</label>
<input
type="password"
name="confirm_password"
class="form-control"
required>
</div>

<button
type="submit"
class="btn-primary">

Update Password

</button>

</form>

</div>

</div>

<?php include "../includes/footer.php"; ?>
