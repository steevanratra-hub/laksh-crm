<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$id = validInt($_POST['id'] ?? null); if(!$id) die('Invalid partner.');
$partner_name = cleanInput($_POST['partner_name'] ?? '',150);
$mobile = preg_replace('/\D/','',cleanInput($_POST['mobile'] ?? '',15));
$email = filter_var(cleanInput($_POST['email'] ?? '',190),FILTER_VALIDATE_EMAIL); if(!$email) die('Valid email is required.');
$city = cleanInput($_POST['city'] ?? '',100); $state = cleanInput($_POST['state'] ?? '',100);
$commission = filter_var($_POST['commission'] ?? 0,FILTER_VALIDATE_FLOAT);
$status = validEnum($_POST['status'] ?? '',array('Active','Inactive'),'Active');
$password = trim((string)($_POST['password'] ?? ''));
$oldPartnerStmt=$conn->prepare('SELECT commission,status FROM partners WHERE id=? LIMIT 1'); $oldPartnerStmt->bind_param('i',$id); $oldPartnerStmt->execute(); $oldPartner=$oldPartnerStmt->get_result()->fetch_assoc();

if(!empty($password)){

    if(($passwordError=passwordValidationError($password))!=='') die(e($passwordError));

    $password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        UPDATE partners SET
        partner_name=?,
        mobile=?,
        email=?,
        password=?,
        city=?,
        state=?,
        commission=?,
        status=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssdsi",
        $partner_name,
        $mobile,
        $email,
        $password,
        $city,
        $state,
        $commission,
        $status,
        $id
    );

}else{

    $stmt = $conn->prepare("
        UPDATE partners SET
        partner_name=?,
        mobile=?,
        email=?,
        city=?,
        state=?,
        commission=?,
        status=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "sssssdsi",
        $partner_name,
        $mobile,
        $email,
        $city,
        $state,
        $commission,
        $status,
        $id
    );

}

$stmt->execute();
activityLog($conn,'Partner Updated','Partners','Partner #'.$id);
if($oldPartner && (float)$oldPartner['commission']!==(float)$commission) addPartnerNotification($conn,$id,'Commission Updated','Your commission rate has been updated.','info','commission-history.php');
if($oldPartner && $oldPartner['status']!=='Active' && $status==='Active') addPartnerNotification($conn,$id,'Profile Approved','Your partner profile has been approved and is active.','success','dashboard.php');

header("Location: all-partners.php?updated=1");
exit();

}

?>
