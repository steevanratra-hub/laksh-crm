<?php
require_once "../config/config.php";
require_once "../config/auth.php";

if(isset($_GET['id'])){

    $id = intval($_GET['id']);
    $commissionStmt=$conn->prepare('SELECT partner_id,lead_id FROM partner_commissions WHERE id=? LIMIT 1'); $commissionStmt->bind_param('i',$id); $commissionStmt->execute(); $commission=$commissionStmt->get_result()->fetch_assoc();

    $stmt = $conn->prepare("
        UPDATE partner_commissions
        SET
            payment_status='Paid',
            payment_date=CURDATE()
        WHERE id=?
    ");

    $stmt->bind_param("i",$id);

    $stmt->execute();
    activityLog($conn,'Status Changed','Commissions','Commission #'.$id.' marked Paid');
    if($commission && $stmt->affected_rows>0) addPartnerNotification($conn,(int)$commission['partner_id'],'Commission Paid','Your commission payment has been marked as paid.','success','commission-history.php');

}

header("Location: partner-commission-history.php?paid=1");
exit();
