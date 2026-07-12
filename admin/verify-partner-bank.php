<?php
require_once "../config/config.php";
require_once "../config/auth.php";

if($_SERVER['REQUEST_METHOD']!=="POST"){ header("Location: partner-bank.php"); exit; }
$id=validInt($_POST['id']??null);
if(!$id){ header("Location: partner-bank.php"); exit; }
$stmt=$conn->prepare("UPDATE partner_bank_details SET is_verified=1,verification_status='Verified',rejection_reason=NULL,updated_at=NOW() WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
activityLog($conn,'Partner Bank Verified','Partners','Bank Detail #'.$id);
header("Location: view-partner-bank.php?id=".$id."&updated=1");
exit;
