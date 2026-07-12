<?php

if(!isset($_SESSION['user_id'])){
    header("Location: ../admin/index.php?error=sessionexpired");
    exit;
}

if(isset($_SESSION['last_activity']) && time() - (int)$_SESSION['last_activity'] > SESSION_IDLE_TIMEOUT){
    loginHistoryEnd($conn);
    destroySecureSession();
    header("Location: ../admin/index.php?error=sessionexpired");
    exit;
}

$_SESSION['last_activity'] = time();

$role = ucfirst(strtolower($_SESSION['user_role'] ?? 'Executive'));
if(!array_key_exists($role, rolePermissions())) accessDenied();
$_SESSION['user_role'] = $role;
requirePermission(pagePermission(basename($_SERVER['PHP_SELF'])));
