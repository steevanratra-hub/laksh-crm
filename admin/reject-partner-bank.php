<?php
require_once "../config/config.php"; require_once "../config/auth.php";
if($_SERVER['REQUEST_METHOD']!=="POST"){ header("Location: partner-bank.php"); exit; }
$id=validInt($_POST['id']??null); $reason=cleanInput($_POST['rejection_reason']??'',1000); if(!$id||$reason===''){ header("Location: partner-bank.php"); exit; }
$stmt=$conn->prepare("UPDATE partner_bank_details SET is_verified=0,verification_status='Rejected',rejection_reason=?,updated_at=NOW() WHERE id=?"); $stmt->bind_param("si",$reason,$id); $stmt->execute(); activityLog($conn,'Partner Bank Rejected','Partners','Bank Detail #'.$id); header("Location: view-partner-bank.php?id=".$id."&updated=1"); exit;
