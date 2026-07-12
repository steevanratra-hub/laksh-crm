<?php

require_once "../config/config.php";
require_once "../config/auth.php";
require_once "bank-functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0){
    header("Location: all-banks.php");
    exit();
}

$bankStmt = $conn->prepare("SELECT id, logo FROM banks WHERE id=? LIMIT 1");
$bankStmt->bind_param("i", $id);
$bankStmt->execute();
$bank = $bankStmt->get_result()->fetch_assoc();

if(!$bank){
    header("Location: all-banks.php");
    exit();
}

$productStmt = $conn->prepare("SELECT COUNT(*) AS total FROM bank_loan_products WHERE bank_id=?");
$productStmt->bind_param("i", $id);
$productStmt->execute();
$productCount = (int)$productStmt->get_result()->fetch_assoc()['total'];

if($productCount > 0){
    header("Location: all-banks.php?blocked=1");
    exit();
}

$leadCount = bankGetLeadCountForBank($conn, $id);

if($leadCount > 0){
    header("Location: all-banks.php?blocked_leads=1");
    exit();
}

$delete = $conn->prepare("DELETE FROM banks WHERE id=?");
$delete->bind_param("i", $id);

if($delete->execute()){
    bankDeleteLogo($bank['logo']);
    header("Location: all-banks.php?deleted=1");
    exit();
}

header("Location: all-banks.php?error=1");
exit();

?>
