<?php
require_once "../config/config.php";
require_once "../config/auth.php";

if($_SERVER['REQUEST_METHOD']!=="POST"){ header("Location: partner-bank-details.php"); exit; }
$partnerId=validInt($_POST['partner_id']??null);
$accountHolderName=cleanInput($_POST['account_holder_name']??'',150);
$bankName=cleanInput($_POST['bank_name']??'',150);
$accountNumber=preg_replace('/\s+/','',cleanInput($_POST['account_number']??'',50));
$ifscCode=strtoupper(cleanInput($_POST['ifsc_code']??'',20));
$upiId=cleanInput($_POST['upi_id']??'',100);
$accountType=validEnum($_POST['account_type']??'',array('Savings','Current','Salary','Other'),'');
$returnUrl="partner-bank-details.php?partner_id=".(int)$partnerId;

if(!$partnerId||$accountHolderName===''||$bankName===''||$accountNumber===''||$ifscCode===''||$accountType===''){
    header("Location: ".$returnUrl."&error=".urlencode("Please complete all required fields.")); exit;
}
$partnerStmt=$conn->prepare("SELECT id FROM partners WHERE id=? LIMIT 1"); $partnerStmt->bind_param("i",$partnerId); $partnerStmt->execute();
if($partnerStmt->get_result()->num_rows===0){ header("Location: partner-bank-details.php?error=".urlencode("Selected partner was not found.")); exit; }

$existingStmt=$conn->prepare("SELECT id FROM partner_bank_details WHERE partner_id=? LIMIT 1"); $existingStmt->bind_param("i",$partnerId); $existingStmt->execute(); $existing=$existingStmt->get_result()->fetch_assoc();

if($existing){
    $stmt=$conn->prepare("UPDATE partner_bank_details SET account_holder_name=?,bank_name=?,account_number=?,ifsc_code=?,upi_id=?,account_type=?,is_verified=0,updated_at=NOW() WHERE partner_id=?");
    $stmt->bind_param("ssssssi",$accountHolderName,$bankName,$accountNumber,$ifscCode,$upiId,$accountType,$partnerId);
}else{
    $stmt=$conn->prepare("INSERT INTO partner_bank_details (partner_id,account_holder_name,bank_name,account_number,ifsc_code,upi_id,account_type,is_verified,created_at,updated_at) VALUES (?,?,?,?,?,?,?,0,NOW(),NOW())");
    $stmt->bind_param("issssss",$partnerId,$accountHolderName,$bankName,$accountNumber,$ifscCode,$upiId,$accountType);
}
if(!$stmt->execute()){
    header("Location: ".$returnUrl."&error=".urlencode("Unable to save bank details. Please try again.")); exit;
}
activityLog($conn,$existing?'Partner Bank Details Updated':'Partner Bank Details Added','Partners','Partner #'.$partnerId);
header("Location: ".$returnUrl."&saved=1"); exit;
