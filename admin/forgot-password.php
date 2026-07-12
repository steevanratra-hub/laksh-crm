<?php

require_once "../config/config.php";
include "../includes/header.php";

?>

<?php

require_once "../config/config.php";

if($_SERVER['REQUEST_METHOD']=="POST"){

    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id,email FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows==0){

        $error="Email not found.";

    }else{

        $user=$result->fetch_assoc();

        $otp = rand(100000,999999);

        $expires = date("Y-m-d H:i:s",strtotime("+10 minutes"));

        $delete=$conn->prepare("DELETE FROM password_resets WHERE email=?");
        $delete->bind_param("s",$email);
        $delete->execute();

        $insert=$conn->prepare("INSERT INTO password_resets(user_id,email,otp,expires_at) VALUES(?,?,?,?)");
        $insert->bind_param("isss",$user['id'],$email,$otp,$expires);
        $insert->execute();

       

    }
    $_SESSION['reset_email'] = $email;
$_SESSION['test_otp'] = $otp;
header("Location: verify-otp.php");
exit;

}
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
    border-radius:50%;
    background:#2563eb;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:30px;
    font-weight:700;
    margin:auto;
    margin-bottom:20px;
}

.auth-card h2{
    margin:0;
    text-align:center;
    color:#1e293b;
}

.auth-card p{
    text-align:center;
    color:#64748b;
    margin-top:8px;
    margin-bottom:30px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    font-weight:600;
    margin-bottom:8px;
    color:#334155;
}

.form-control{
    width:100%;
    height:52px;
    border:1px solid #dbe2ea;
    border-radius:10px;
    padding:0 16px;
    font-size:15px;
    outline:none;
    transition:.3s;
    box-sizing:border-box;
}

.form-control:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,.12);
}

.btn-primary{
    width:100%;
    height:52px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.btn-primary:hover{
    background:#1d4ed8;
}

.back-login{
    margin-top:20px;
    text-align:center;
}

.back-login a{
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}

.back-login a:hover{
    text-decoration:underline;
}

</style>

<div class="auth-wrapper">

<div class="auth-card">

<div class="auth-logo">
L
</div>

<h2>Forgot Password</h2>

<p>Enter your registered email address to receive an OTP.</p>

<form method="POST">

<div class="form-group">

<label>Email Address</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter your email"
required>

</div>

<button
type="submit"
class="btn-primary">

📩 Send OTP

</button>

</form>

<div class="back-login">

<a href="../index.php">← Back to Login</a>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>