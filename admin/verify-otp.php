<?php

require_once "../config/config.php";


if(!isset($_SESSION['reset_email'])){
    header("Location: forgot-password.php");
    exit;
}

if($_SERVER['REQUEST_METHOD']=="POST"){

    $otp = trim($_POST['otp']);
    $email = $_SESSION['reset_email'];

    $stmt = $conn->prepare("
        SELECT *
        FROM password_resets
        WHERE email=?
        AND otp=?
        AND expires_at > NOW()
        LIMIT 1
    ");

    $stmt->bind_param("ss",$email,$otp);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows==1){

        $_SESSION['otp_verified'] = true;
        $_SESSION['reset_email'] = $email;

        header("Location: reset-password.php");
        exit;

    }else{

        $error = "Invalid or Expired OTP.";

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
    font-size:18px;
    text-align:center;
    letter-spacing:8px;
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

<h2>OTP Verification</h2>

<p>Enter the 6-digit OTP sent to your email.</p>
<?php if(isset($_SESSION['test_otp'])) { ?>
    <div style="background:#d1fae5;color:#065f46;padding:10px;border-radius:8px;margin-bottom:15px;text-align:center;font-weight:bold;">
        Test OTP: <?= $_SESSION['test_otp']; ?>
    </div>
<?php } ?>

<?php if(isset($error)){ ?>

<div class="error-box">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label>OTP</label>

<input
type="text"
name="otp"
maxlength="6"
class="form-control"
placeholder="000000"
required>

</div>

<button
type="submit"
class="btn-primary">

Verify OTP

</button>

</form>

</div>

</div>

<?php include "../includes/footer.php"; ?>