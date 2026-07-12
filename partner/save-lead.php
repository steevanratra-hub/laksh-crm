<?php

require_once "auth.php";
require_once "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name    = trim($_POST['customer_name']);
    $mobile           = trim($_POST['mobile']);
    $alternate_mobile = trim($_POST['alternate_mobile']);
    $loan_type        = trim($_POST['loan_type']);
    $loan_amount      = !empty($_POST['loan_amount']) ? $_POST['loan_amount'] : 0;
    $monthly_income   = !empty($_POST['monthly_income']) ? $_POST['monthly_income'] : 0;
    $city             = trim($_POST['city']);
    $state            = trim($_POST['state']);
    $remarks          = trim($_POST['remarks']);

    // Logged-in Partner ID
    $partner_id = intval($_SESSION['partner_id']);

    // Default Status
    $status = "New";

    $sql = "INSERT INTO leads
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
    )";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare Failed : " . $conn->error);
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

    if ($stmt->execute()) {
        $leadId=(int)$conn->insert_id;
        addNotificationForAllAdmins($conn,'New Lead','Partner '.($_SESSION['partner_name'] ?? 'account').' added a new lead for '.$customer_name.'.','info','view-lead.php?id='.$leadId);
        header("Location: all-leads.php?success=1");
        exit();

    } else {

        die("Database Error : " . $stmt->error);

    }

} else {

    header("Location: add-lead.php");
    exit();

}
?>
