<?php
require_once "auth.php";

if($_SERVER['REQUEST_METHOD']!=="POST"){
    header("Location: bank-details.php");
    exit;
}

$partner_id=(int)$_SESSION['partner_id'];
$accountHolderName=cleanInput($_POST['account_holder_name']??'',150);
$bankName=cleanInput($_POST['bank_name']??'',150);
$accountNumber=preg_replace('/\s+/','',cleanInput($_POST['account_number']??'',50));
$ifscCode=strtoupper(cleanInput($_POST['ifsc_code']??'',20));
$upiId=cleanInput($_POST['upi_id']??'',100);
$accountType=validEnum($_POST['account_type']??'',array('Savings','Current','Salary','Other'),'');

if($accountHolderName===''||$bankName===''||$accountNumber===''||$ifscCode===''||$accountType===''){
    header("Location: bank-details.php?error=".urlencode("Please complete all required fields."));
    exit;
}

$existingStmt=$conn->prepare("SELECT id,cancelled_cheque FROM partner_bank_details WHERE partner_id=? LIMIT 1");
$existingStmt->bind_param("i",$partner_id);
$existingStmt->execute();
$existing=$existingStmt->get_result()->fetch_assoc();
if($existing){
    $chequeName=$existing['cancelled_cheque'];
}else{
    $chequeName='';
}
$newChequePath='';
if(isset($_FILES['cancelled_cheque'])&&($_FILES['cancelled_cheque']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){ $uploadError=''; $uploaded=secureUpload($_FILES['cancelled_cheque'],"../uploads/partner-bank-details/".$partner_id."/",$uploadError); if(!$uploaded){ header("Location: bank-details.php?error=".urlencode($uploadError)); exit; } $chequeName=$uploaded['name']; $newChequePath=$uploaded['path']; }
if($existing){ $stmt=$conn->prepare("UPDATE partner_bank_details SET account_holder_name=?,bank_name=?,account_number=?,ifsc_code=?,upi_id=?,account_type=?,cancelled_cheque=?,is_verified=0,verification_status='Pending',rejection_reason=NULL,updated_at=NOW() WHERE partner_id=?"); $stmt->bind_param("sssssssi",$accountHolderName,$bankName,$accountNumber,$ifscCode,$upiId,$accountType,$chequeName,$partner_id); }
else{ $stmt=$conn->prepare("INSERT INTO partner_bank_details (partner_id,account_holder_name,bank_name,account_number,ifsc_code,upi_id,account_type,cancelled_cheque,is_verified,verification_status,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,0,'Pending',NOW(),NOW())"); $stmt->bind_param("isssssss",$partner_id,$accountHolderName,$bankName,$accountNumber,$ifscCode,$upiId,$accountType,$chequeName); }

if(!$stmt->execute()){
    if($newChequePath!==''&&is_file($newChequePath)) unlink($newChequePath);
    header("Location: bank-details.php?error=".urlencode("Unable to save bank details. Please try again."));
    exit;
}
if($existing&&!empty($existing['cancelled_cheque'])&&$existing['cancelled_cheque']!==$chequeName){ $oldPath="../uploads/partner-bank-details/".$partner_id."/".basename($existing['cancelled_cheque']); if(is_file($oldPath)) unlink($oldPath); }

activityLog($conn,$existing?'Bank Details Updated':'Bank Details Added','Partner Bank Details');
addNotificationForAllAdmins($conn,'Bank Details Updated','Partner '.($_SESSION['partner_name'] ?? 'account').' updated bank details for review.','info','partner-bank.php');
header("Location: bank-details.php?saved=1");
exit;
