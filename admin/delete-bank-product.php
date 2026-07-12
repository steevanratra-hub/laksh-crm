<?php

require_once "../config/config.php";
require_once "../config/auth.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0){
    header("Location: bank-products.php");
    exit();
}

$productStmt = $conn->prepare("SELECT id FROM bank_loan_products WHERE id=? LIMIT 1");
$productStmt->bind_param("i", $id);
$productStmt->execute();

if($productStmt->get_result()->num_rows == 0){
    header("Location: bank-products.php");
    exit();
}

$leadStmt = $conn->prepare("SELECT COUNT(*) AS total FROM leads WHERE bank_product_id=?");
$leadStmt->bind_param("i", $id);
$leadStmt->execute();
$leadCount = (int)$leadStmt->get_result()->fetch_assoc()['total'];

if($leadCount > 0){
    header("Location: bank-products.php?blocked=1");
    exit();
}

$delete = $conn->prepare("DELETE FROM bank_loan_products WHERE id=?");
$delete->bind_param("i", $id);

if($delete->execute()){
    header("Location: bank-products.php?deleted=1");
    exit();
}

header("Location: bank-products.php?error=1");
exit();

?>
