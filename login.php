<?php
require_once 'config/config.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: admin/index.php');
    exit;
}

$username=cleanInput($_POST['mobile'] ?? '',100);
$password=(string)($_POST['password'] ?? '');
if($username==='' || $password===''){
    header('Location: admin/index.php?error=invalid');
    exit;
}

$stmt=$conn->prepare('SELECT id,full_name AS name,username,password,role,status,failed_login_attempts,locked_until FROM users WHERE username=? LIMIT 1');
$stmt->bind_param('s',$username);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();

if(!$user || strcasecmp((string)$user['status'],'Active')!==0){
    loginHistoryStart($conn,null,$username,'Admin','Failed');
    usleep(350000);
    header('Location: admin/index.php?error=invalid');
    exit;
}

if(!empty($user['locked_until']) && strtotime($user['locked_until'])>time()){
    loginHistoryStart($conn,(int)$user['id'],$user['name'],'Admin','Locked');
    header('Location: admin/index.php?error=locked');
    exit;
}

if(!password_verify($password,$user['password'])){
    $attempts=(int)$user['failed_login_attempts']+1;
    $lockedUntil=$attempts>=LOGIN_MAX_ATTEMPTS ? date('Y-m-d H:i:s',time()+LOGIN_LOCK_SECONDS) : null;
    $update=$conn->prepare('UPDATE users SET failed_login_attempts=?,locked_until=? WHERE id=?');
    $update->bind_param('isi',$attempts,$lockedUntil,$user['id']);
    $update->execute();
    loginHistoryStart($conn,(int)$user['id'],$user['name'],'Admin',$lockedUntil?'Locked':'Failed');
    usleep(350000);
    header('Location: admin/index.php?error='.($lockedUntil?'locked':'invalid'));
    exit;
}

$role=ucfirst(strtolower($user['role'] ?: 'Executive'));
if(!array_key_exists($role,rolePermissions())){
    loginHistoryStart($conn,(int)$user['id'],$user['name'],'Admin','Failed');
    header('Location: admin/index.php?error=access');
    exit;
}

$reset=$conn->prepare('UPDATE users SET failed_login_attempts=0,locked_until=NULL,last_login_at=NOW() WHERE id=?');
$reset->bind_param('i',$user['id']);
$reset->execute();

session_regenerate_id(true);
$_SESSION['user_id']=(int)$user['id'];
$_SESSION['user_name']=$user['name'];
$_SESSION['user_role']=$role;
$_SESSION['last_activity']=time();
$_SESSION['login_history_id']=loginHistoryStart($conn,(int)$user['id'],$user['name'],'Admin','Success');
activityLog($conn,'Login','Authentication');

header('Location: admin/dashboard.php');
exit;
