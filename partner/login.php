<?php
require_once("../config/config.php");

if(isset($_SESSION['partner_id'])){ header("Location: dashboard.php"); exit; }

$error="";
if(isset($_POST['login'])){
    $email=filter_var(cleanInput($_POST['email']??'',190),FILTER_VALIDATE_EMAIL);
    $password=$_POST['password']??'';
    if(empty($email)||empty($password)){
        $error="Please enter Email and Password.";
    }else{
        $stmt=$conn->prepare("SELECT * FROM partners WHERE email=? AND status='Active' LIMIT 1");
        $stmt->bind_param("s",$email); $stmt->execute(); $result=$stmt->get_result();
        if($result->num_rows===1){
            $partner=$result->fetch_assoc();
            if(!empty($partner['locked_until'])&&strtotime($partner['locked_until'])>time()){
                loginHistoryStart($conn,(int)$partner['id'],$partner['partner_name'],'Partner','Locked');
                $error="Account locked. Please try again after 15 minutes.";
            }elseif(password_verify($password,$partner['password'])){
                $reset=$conn->prepare("UPDATE partners SET failed_login_attempts=0,locked_until=NULL,last_login_at=NOW() WHERE id=?");
                $reset->bind_param("i",$partner['id']); $reset->execute(); session_regenerate_id(true);
                $_SESSION['partner_id']=$partner['id']; $_SESSION['partner_name']=$partner['partner_name']; $_SESSION['partner_email']=$partner['email']; $_SESSION['user_role']='Partner'; $_SESSION['last_activity']=time();
                $_SESSION['login_history_id']=loginHistoryStart($conn,(int)$partner['id'],$partner['partner_name'],'Partner','Success');
                activityLog($conn,'Login','Authentication'); header("Location: dashboard.php"); exit;
            }else{
                $attempts=(int)($partner['failed_login_attempts']??0)+1;
                $lockedUntil=$attempts>=LOGIN_MAX_ATTEMPTS?date('Y-m-d H:i:s',time()+LOGIN_LOCK_SECONDS):null;
                $update=$conn->prepare("UPDATE partners SET failed_login_attempts=?,locked_until=? WHERE id=?");
                $update->bind_param("isi",$attempts,$lockedUntil,$partner['id']); $update->execute();
                loginHistoryStart($conn,(int)$partner['id'],$partner['partner_name'],'Partner',$lockedUntil?'Locked':'Failed'); usleep(350000);
                $error=$lockedUntil?"Account locked for 15 minutes.":"Invalid Email or Password.";
            }
        }else{
            loginHistoryStart($conn,null,(string)$email,'Partner','Failed'); usleep(350000); $error="Invalid Email or Password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Partner Login | Laksh CRM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
<style>
*{box-sizing:border-box}body{min-height:100vh;margin:0;background:linear-gradient(135deg,#f4f9fe 0%,#e6f3fc 52%,#f8fbff 100%);color:#1e293b;font-family:Inter,Arial,sans-serif}.partner-login-shell{position:relative;display:grid;grid-template-columns:minmax(0,1.15fr) minmax(390px,.85fr);min-height:100vh;overflow:hidden}.partner-login-shell:before,.partner-login-shell:after{position:absolute;content:"";border-radius:50%;pointer-events:none}.partner-login-shell:before{top:-220px;left:-160px;width:560px;height:560px;border:72px solid rgba(18,150,219,.07)}.partner-login-shell:after{right:30%;bottom:-220px;width:410px;height:410px;background:radial-gradient(circle,rgba(22,163,74,.1),transparent 68%)}.partner-login-intro{position:relative;z-index:1;display:flex;flex-direction:column;justify-content:center;padding:60px max(7vw,48px);background:linear-gradient(145deg,#0a6fc2,#1296db 62%,#31a6e4);color:#fff;overflow:hidden}.partner-login-intro:after{position:absolute;right:-110px;bottom:-155px;width:460px;height:460px;border:70px solid rgba(255,255,255,.08);border-radius:50%;content:""}.partner-brand{display:flex;align-items:center;gap:11px;position:absolute;top:42px;left:max(7vw,48px)}.partner-brand-mark{display:grid;width:42px;height:42px;place-items:center;border:1px solid rgba(255,255,255,.35);border-radius:13px;background:rgba(255,255,255,.16);font-size:15px;font-weight:800;letter-spacing:.04em}.partner-brand strong{display:block;font-size:14px;letter-spacing:.04em}.partner-brand small{display:block;margin-top:2px;color:rgba(255,255,255,.78);font-size:9px;font-weight:600;letter-spacing:.08em;text-transform:uppercase}.intro-content{position:relative;z-index:1;max-width:580px}.intro-eyebrow{display:inline-flex;align-items:center;gap:7px;margin-bottom:15px;color:#d9f2ff;font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase}.intro-content h1{max-width:580px;margin:0;color:#fff;font-size:clamp(30px,3.2vw,47px);line-height:1.13;letter-spacing:-.045em}.intro-content>p{max-width:500px;margin:17px 0 26px;color:rgba(255,255,255,.84);font-size:13px;line-height:1.7}.loan-points{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;max-width:540px}.loan-point{display:flex;align-items:center;gap:9px;padding:12px 13px;border:1px solid rgba(255,255,255,.17);border-radius:12px;background:rgba(255,255,255,.095);color:#f5fbff;font-size:11px;font-weight:600}.loan-point i{display:grid;width:26px;height:26px;place-items:center;border-radius:8px;background:rgba(255,255,255,.15);color:#d7f4ff;font-size:11px}.intro-trust{display:flex;align-items:center;gap:18px;margin-top:30px;color:rgba(255,255,255,.75);font-size:10px}.intro-trust span{display:flex;align-items:center;gap:6px}.intro-trust i{color:#bff2d1}.partner-login-panel{position:relative;z-index:2;display:flex;align-items:center;justify-content:center;padding:34px;background:rgba(255,255,255,.74);backdrop-filter:blur(12px)}.partner-login-card{width:min(100%,410px);padding:33px;border:1px solid #e1ebf4;border-radius:20px;background:#fff;box-shadow:0 25px 60px rgba(20,74,120,.14)}.login-card-heading{margin-bottom:25px}.login-card-heading span{display:inline-flex;align-items:center;gap:6px;color:#0a6fc2;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}.login-card-heading h2{margin:8px 0 6px;color:#1e293b;font-size:24px;letter-spacing:-.035em}.login-card-heading p{margin:0;color:#718197;font-size:11px;line-height:1.5}.login-alert{display:flex;align-items:flex-start;gap:8px;margin-bottom:17px;padding:11px 12px;border:1px solid #fecaca;border-radius:10px;background:#fff5f5;color:#b42318;font-size:10px;line-height:1.45}.login-field{margin-bottom:16px}.login-field label{display:block;margin-bottom:7px;color:#455a70;font-size:10px;font-weight:750}.login-input{position:relative}.login-input>i{position:absolute;top:15px;left:13px;color:#7e94aa;font-size:12px}.login-input input{width:100%;height:44px;padding:0 42px 0 36px;border:1px solid #d7e3ed;border-radius:10px;outline:0;background:#fbfdff;color:#263a50;font:inherit;font-size:11px;transition:.2s}.login-input input:focus{border-color:#5db7e9;background:#fff;box-shadow:0 0 0 4px rgba(18,150,219,.1)}.password-toggle{position:absolute;top:4px;right:4px;width:36px;height:36px;border:0;border-radius:8px;background:transparent;color:#74899f;cursor:pointer}.password-toggle:hover{background:#edf7fd;color:#0a6fc2}.login-options{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:4px 0 21px;color:#718197;font-size:10px}.login-options label{display:flex;align-items:center;gap:6px}.login-options input{width:14px;height:14px;accent-color:#1296db}.login-options a{color:#0a6fc2;font-weight:700;text-decoration:none}.partner-login-btn{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;height:45px;border:0;border-radius:10px;background:linear-gradient(135deg,#1296db,#0a6fc2);box-shadow:0 11px 20px rgba(18,150,219,.22);color:#fff;font:inherit;font-size:11px;font-weight:750;cursor:pointer;transition:.22s}.partner-login-btn:hover{box-shadow:0 15px 26px rgba(18,150,219,.28);transform:translateY(-1px)}.login-security-note{display:flex;justify-content:center;align-items:center;gap:6px;margin:19px 0 0;color:#8a9bad;font-size:9px}.login-security-note i{color:#16a34a}.partner-login-footer{margin-top:22px;padding-top:16px;border-top:1px solid #ebf0f5;color:#96a5b4;font-size:9px;text-align:center}@media(max-width:850px){.partner-login-shell{display:block}.partner-login-intro{min-height:360px;padding:95px 28px 40px}.partner-brand{top:27px;left:28px}.partner-login-panel{padding:28px 16px 38px}.intro-content h1{font-size:32px}.intro-trust{margin-top:22px}}@media(max-width:480px){.partner-login-intro{min-height:auto;padding-bottom:35px}.loan-points{grid-template-columns:1fr}.intro-trust{align-items:flex-start;flex-direction:column;gap:8px}.partner-login-card{padding:26px 21px;border-radius:17px}.login-options{font-size:9px}}
</style>
</head>
<body>
<main class="partner-login-shell">
    <section class="partner-login-intro">
        <div class="partner-brand"><span class="partner-brand-mark">LI</span><span><strong>Laksh India</strong><small>Partner Workspace</small></span></div>
        <div class="intro-content"><span class="intro-eyebrow"><i class="fa-solid fa-shield-halved"></i> Trusted finance partner</span><h1>Better loan opportunities, managed in one place.</h1><p>Use the Laksh India Partner Workspace to submit leads, upload documents and track commission progress with confidence.</p><div class="loan-points"><span class="loan-point"><i class="fa-solid fa-percent"></i> Competitive loan rates</span><span class="loan-point"><i class="fa-solid fa-bolt"></i> Faster profile review</span><span class="loan-point"><i class="fa-solid fa-building-columns"></i> Multiple loan categories</span><span class="loan-point"><i class="fa-solid fa-handshake"></i> Dedicated partner support</span></div><div class="intro-trust"><span><i class="fa-solid fa-circle-check"></i> Secure account access</span><span><i class="fa-solid fa-circle-check"></i> Transparent lead tracking</span></div></div>
    </section>
    <section class="partner-login-panel"><div class="partner-login-card"><div class="login-card-heading"><span><i class="fa-solid fa-arrow-right-to-bracket"></i> Partner access</span><h2>Welcome back</h2><p>Sign in to manage your customer leads and loan services.</p></div><?php if($error!=""){ ?><div class="login-alert"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($error) ?></span></div><?php } ?><form method="POST"><div class="login-field"><label for="email">Email Address</label><div class="login-input"><i class="fa-regular fa-envelope"></i><input id="email" type="email" name="email" placeholder="Enter your email" required></div></div><div class="login-field"><label for="password">Password</label><div class="login-input"><i class="fa-solid fa-lock"></i><input id="password" type="password" name="password" placeholder="Enter your password" required><button class="password-toggle" type="button" onclick="togglePassword()" aria-label="Show password"><i class="fa-regular fa-eye" id="eye"></i></button></div></div><div class="login-options"><label><input type="checkbox" id="remember"><span>Remember me</span></label><a href="#">Need help signing in?</a></div><button type="submit" name="login" class="partner-login-btn"><i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In to Workspace</button></form><p class="login-security-note"><i class="fa-solid fa-lock"></i> Your information is protected with secure access controls.</p><footer class="partner-login-footer">&copy; <?= date('Y') ?> Laksh India Loan Services. All rights reserved.</footer></div></section>
</main>
<script>function togglePassword(){var password=document.getElementById('password'),eye=document.getElementById('eye'),show=password.type==='password';password.type=show?'text':'password';eye.className=show?'fa-regular fa-eye-slash':'fa-regular fa-eye';}</script>
</body>
</html>
