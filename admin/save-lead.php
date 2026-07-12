<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if($_SERVER['REQUEST_METHOD'] != "POST"){
    header("Location: add-lead.php");
    exit();
}

$allowedStatuses = array(
    "New",
    "Contacted",
    "Documents Pending",
    "Bank Processing",
    "Approved",
    "Rejected",
    "Disbursed"
);

$customer_name = cleanInput($_POST['customer_name'] ?? '',150);
$mobile = preg_replace('/\D/','',cleanInput($_POST['mobile'] ?? '',15));
$alternate_mobile = preg_replace('/\D/','',cleanInput($_POST['alternate_mobile'] ?? '',15));
$loan_type = cleanInput($_POST['loan_type'] ?? '',100);
$loan_amount = isset($_POST['loan_amount']) && $_POST['loan_amount'] !== "" ? (float)$_POST['loan_amount'] : 0;
$monthly_income = isset($_POST['monthly_income']) && $_POST['monthly_income'] !== "" ? (float)$_POST['monthly_income'] : 0;
$city = cleanInput($_POST['city'] ?? '',100);
$state = cleanInput($_POST['state'] ?? '',100);
$remarks = cleanInput($_POST['remarks'] ?? '',2000);
$partner_id = isset($_POST['partner_id']) && $_POST['partner_id'] !== "" ? (int)$_POST['partner_id'] : null;
$status = isset($_POST['status']) ? trim($_POST['status']) : "New";

if($customer_name == ""){
    die("Customer name is required.");
}

if($mobile == ""){
    die("Mobile number is required.");
}

if($loan_type == ""){
    die("Loan type is required.");
}

if($loan_amount < 0 || $monthly_income < 0){
    die("Loan amount and monthly income cannot be negative.");
}

if(!in_array($status, $allowedStatuses)){
    $status = "New";
}

if($partner_id !== null){
    $partnerStmt = $conn->prepare("SELECT id FROM partners WHERE id=? AND status='Active' LIMIT 1");
    $partnerStmt->bind_param("i", $partner_id);
    $partnerStmt->execute();

    if($partnerStmt->get_result()->num_rows == 0){
        die("Selected partner is invalid or inactive.");
    }
}

$stmt = $conn->prepare("
INSERT INTO leads
(
    customer_name,
    mobile,
    alternate_mobile,
    loan_type,
    loan_amount,
    monthly_income,
    city,
    state,
    remarks,
    partner_id,
    status
)
VALUES
(
    ?,?,?,?,?,?,?,?,?,?,?
)
");

if(!$stmt){
    die("Prepare Failed: ".$conn->error);
}

$stmt->bind_param(
    "ssssddsssis",
    $customer_name,
    $mobile,
    $alternate_mobile,
    $loan_type,
    $loan_amount,
    $monthly_income,
    $city,
    $state,
    $remarks,
    $partner_id,
    $status
);

if($stmt->execute()){
    activityLog($conn,'Add Lead','Leads','Lead #'.$conn->insert_id.' - '.$customer_name);
    $leadId=(int)$conn->insert_id;
    addNotificationForAllAdmins($conn,'New Lead','A new lead has been added for '.$customer_name.'.','info','view-lead.php?id='.$leadId);
    header("Location: all-leads.php?success=1");
    exit();
}

die("Database Error: ".$stmt->error);

?>
