<?php

require_once "../config/config.php";
require_once "../config/auth.php";

$admin_id = (int)$_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$action = isset($_GET['action']) ? trim($_GET['action']) : (isset($_POST['action']) ? trim($_POST['action']) : "");
$return_lead_id = isset($_GET['lead_id']) ? (int)$_GET['lead_id'] : (isset($_POST['lead_id']) ? (int)$_POST['lead_id'] : 0);

if($id <= 0 || !in_array($action, array("verify", "reject"))){
    die("Invalid Request.");
}

$stmt = $conn->prepare("
SELECT
    ld.id,
    ld.lead_id,
    ld.status,
    ld.original_name,
    dm.document_name,
    l.customer_name,
    l.partner_id
FROM lead_documents ld
INNER JOIN documents_master dm ON dm.id = ld.document_id
INNER JOIN leads l ON l.id = ld.lead_id
WHERE ld.id=?
LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Document not found.");
}

$document = $result->fetch_assoc();

if($return_lead_id <= 0){
    $return_lead_id = (int)$document['lead_id'];
}

if($document['status'] != "Uploaded"){
    die("Only uploaded documents can be verified or rejected.");
}

if($action == "verify"){
    $now = date("Y-m-d H:i:s");
    $status = "Verified";
    $rejectReason = null;

    $update = $conn->prepare("
    UPDATE lead_documents
    SET status=?,
        reject_reason=?,
        verified_by=?,
        verified_at=?
    WHERE id=?
    ");
    $update->bind_param("ssisi", $status, $rejectReason, $admin_id, $now, $id);

    if(!$update->execute()){
        die("Database Error: ".$update->error);
    }
    activityLog($conn,'Status Changed','Documents','Document #'.$id.' set to Verified');
    if(!empty($document['partner_id'])) addPartnerNotification($conn,(int)$document['partner_id'],'Document Verified','A document for '.$document['customer_name'].' has been verified.','success','documents.php?lead_id='.$document['lead_id']);

    header("Location: view-documents.php?lead_id=".$return_lead_id."&verified=1");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $rejectReason = isset($_POST['reject_reason']) ? trim($_POST['reject_reason']) : "";

    if($rejectReason == ""){
        die("Reject reason is required.");
    }

    $now = date("Y-m-d H:i:s");
    $status = "Rejected";

    $update = $conn->prepare("
    UPDATE lead_documents
    SET status=?,
        reject_reason=?,
        verified_by=?,
        verified_at=?
    WHERE id=?
    ");
    $update->bind_param("ssisi", $status, $rejectReason, $admin_id, $now, $id);

    if(!$update->execute()){
        die("Database Error: ".$update->error);
    }
    activityLog($conn,'Status Changed','Documents','Document #'.$id.' set to Rejected');

    header("Location: view-documents.php?lead_id=".$return_lead_id."&rejected=1");
    exit();
}

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="reject-card">
    <h2>Reject Document</h2>
    <p><?= htmlspecialchars($document['customer_name']); ?> | <?= htmlspecialchars($document['document_name']); ?></p>
    <p class="file-name"><?= htmlspecialchars($document['original_name']); ?></p>

    <form method="POST" action="verify-document.php">
        <input type="hidden" name="id" value="<?= $id; ?>">
        <input type="hidden" name="action" value="reject">
        <input type="hidden" name="lead_id" value="<?= $return_lead_id; ?>">

        <div class="form-group">
            <label>Reject Reason</label>
            <textarea name="reject_reason" class="form-control" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn">Reject Document</button>
        <a href="view-documents.php?lead_id=<?= $return_lead_id; ?>" class="btn-sm view">Cancel</a>
    </form>
</div>

</div>

</div>

</div>

<style>
.reject-card{
    max-width:650px;
    background:#fff;
    border-radius:14px;
    padding:28px;
    box-shadow:0 8px 22px rgba(0,0,0,.08);
}

.reject-card p{
    margin:8px 0;
    color:#64748b;
}

.file-name{
    color:#111827 !important;
    font-weight:600;
}

textarea.form-control{
    min-height:130px;
    resize:vertical;
}
</style>

<?php include "../includes/footer.php"; ?>
