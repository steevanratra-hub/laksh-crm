<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $partner_name = cleanInput($_POST['partner_name'] ?? '',150);
    $mobile = preg_replace('/\D/','',cleanInput($_POST['mobile'] ?? '',15));
    $email = filter_var(cleanInput($_POST['email'] ?? '',190),FILTER_VALIDATE_EMAIL);
    $plainPassword = (string)($_POST['password'] ?? '');
    $passwordError=passwordValidationError($plainPassword);
    if($passwordError!=='' || !$email) die(e($passwordError ?: 'Valid email is required.'));
    $password = password_hash($plainPassword, PASSWORD_DEFAULT);
    $city = cleanInput($_POST['city'] ?? '',100);
    $state = cleanInput($_POST['state'] ?? '',100);
    $commission = filter_var($_POST['commission'] ?? 0,FILTER_VALIDATE_FLOAT);
    $status = validEnum($_POST['status'] ?? '',array('Active','Inactive'),'Active');

    $sql = "INSERT INTO partners
(partner_name,mobile,email,password,city,state,commission,status)    VALUES(?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssds",
        $partner_name,
        $mobile,
        $email,
        $password,
        $city,
        $state,
        $commission,
        $status
    );

    $stmt->execute();
    $newPartnerId=(int)$conn->insert_id;
    activityLog($conn,'Partner Added','Partners','Partner #'.$newPartnerId.' - '.$partner_name);
    addNotificationForAllAdmins($conn,'New Partner','New partner '.$partner_name.' has been added.','success','view-partner.php?id='.$newPartnerId);
    if($status==='Active') addPartnerNotification($conn,$newPartnerId,'Profile Approved','Your partner profile has been approved and is active.','success','dashboard.php');

    header("Location: all-partners.php?success=1");
    exit();

}
