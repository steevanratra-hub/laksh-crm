<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST['id']);

    $customer_name = cleanInput($_POST['customer_name'] ?? '',150);
    $mobile = preg_replace('/\D/','',cleanInput($_POST['mobile'] ?? '',15));
    $loan_type = cleanInput($_POST['loan_type'] ?? '',100);
    $loan_amount = floatval($_POST['loan_amount']);

    $partner_id = !empty($_POST['partner_id'])
        ? intval($_POST['partner_id'])
        : NULL;

    $status = validEnum($_POST['status'] ?? '',array('New','Contacted','Documents Pending','Bank Processing','Approved','Rejected','Disbursed'),'New');
    $oldStmt=$conn->prepare('SELECT status,partner_id FROM leads WHERE id=? LIMIT 1'); $oldStmt->bind_param('i',$id); $oldStmt->execute(); $oldLead=$oldStmt->get_result()->fetch_assoc();

    $stmt = $conn->prepare("
        UPDATE leads
        SET
            customer_name=?,
            mobile=?,
            loan_type=?,
            loan_amount=?,
            partner_id=?,
            status=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "sssdisi",
        $customer_name,
        $mobile,
        $loan_type,
        $loan_amount,
        $partner_id,
        $status,
        $id
    );

   if($stmt->execute()){

    // Commission Entry
    $commissionCreated=false;
    if($status == "Approved" && !empty($partner_id)){

        // Partner Commission %
        $partnerStmt=$conn->prepare("SELECT commission FROM partners WHERE id=?"); $partnerStmt->bind_param('i',$partner_id); $partnerStmt->execute(); $partner=$partnerStmt->get_result()->fetch_assoc();

        if($partner){

            $commission_amount = ($loan_amount * $partner['commission']) / 100;

            // Duplicate Check
            $checkStmt=$conn->prepare("SELECT id FROM partner_commissions WHERE lead_id=?"); $checkStmt->bind_param('i',$id); $checkStmt->execute(); $check=$checkStmt->get_result();

            if($check->num_rows == 0){

                $insert = $conn->prepare("
                    INSERT INTO partner_commissions
                    (partner_id, lead_id, commission_amount)
                    VALUES (?, ?, ?)
                ");

                $insert->bind_param(
                    "iid",
                    $partner_id,
                    $id,
                    $commission_amount
                );

                if($insert->execute()) $commissionCreated=true;
            }
        }
    }

    activityLog($conn,'Edit Lead','Leads','Lead #'.$id);
    if(($oldLead['status'] ?? '')!==$status) activityLog($conn,'Status Changed','Leads','Lead #'.$id.': '.($oldLead['status'] ?? 'Unknown').' to '.$status);
    $notificationPartnerId=!empty($partner_id) ? $partner_id : (int)($oldLead['partner_id'] ?? 0);
    if($notificationPartnerId && ($oldLead['status'] ?? '')!==$status && $status==='Approved') addPartnerNotification($conn,$notificationPartnerId,'Lead Approved',$customer_name.' has been approved.','success','view-lead.php?id='.$id);
    if($notificationPartnerId && ($oldLead['status'] ?? '')!==$status && $status==='Rejected') addPartnerNotification($conn,$notificationPartnerId,'Lead Rejected',$customer_name.' has been rejected.','error','view-lead.php?id='.$id);
    if($commissionCreated) addPartnerNotification($conn,$partner_id,'Commission Updated','A commission has been added for '.$customer_name.'.','success','commission-history.php');
    header("Location: all-leads.php?updated=1");
    exit();

}else{

    die("Update Failed : ".$stmt->error);

}
}

