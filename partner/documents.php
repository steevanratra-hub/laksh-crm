<?php

require_once "auth.php";

include "../includes/header.php";

$partner_id = (int)$_SESSION['partner_id'];

if(!isset($_GET['lead_id']) || (int)$_GET['lead_id'] <= 0){
    die("Invalid Request");
}

$lead_id = (int)$_GET['lead_id'];

$stmt = $conn->prepare("
SELECT *
FROM leads
WHERE id=?
AND partner_id=?
LIMIT 1
");
$stmt->bind_param("ii", $lead_id, $partner_id);
$stmt->execute();
$leadResult = $stmt->get_result();

if($leadResult->num_rows == 0){
    die("Lead not found");
}

$lead = $leadResult->fetch_assoc();

$stmtDocuments = $conn->prepare("
SELECT
    dm.id,
    dm.document_code,
    dm.document_name,
    dm.is_required,
    ld.file_name,
    ld.original_name,
    ld.status AS upload_status,
    ld.reject_reason,
    ld.uploaded_at,
    ld.verified_at
FROM documents_master dm
LEFT JOIN lead_documents ld
    ON ld.document_id = dm.id
    AND ld.lead_id = ?
WHERE dm.status='Active'
ORDER BY dm.sort_order ASC, dm.id ASC
");
$stmtDocuments->bind_param("i", $lead_id);
$stmtDocuments->execute();
$documents = $stmtDocuments->get_result();

$totalDocuments = 0;
$completedDocuments = 0;

?>
<div class="wrapper">

<?php include "../includes/sidebar-partner.php"; ?>

<div class="main">

<?php include "../includes/topbar-partner.php"; ?>

<div class="content">

<div class="documents-header">
    <div>
        <h2>Customer Documents</h2>
        <p><?= htmlspecialchars($lead['customer_name']); ?> | <?= htmlspecialchars($lead['loan_type']); ?></p>
    </div>
    <a class="partner-action partner-action-secondary" href="all-leads.php"><i class="fa-solid fa-arrow-left"></i><span>Back to Leads</span></a>
</div>

<?php if(isset($_GET['uploaded'])){ ?>
<div class="alert-success">Document uploaded successfully.</div>
<?php } ?>

<div class="documents-grid">

<?php while($doc = $documents->fetch_assoc()){
    $totalDocuments++;
    $status = $doc['upload_status'] ?: "Pending";
    if($status == "Uploaded" || $status == "Verified"){
        $completedDocuments++;
    }

    $badgeClass = "pending";
    if($status == "Uploaded"){
        $badgeClass = "uploaded";
    }elseif($status == "Verified"){
        $badgeClass = "approved";
    }elseif($status == "Rejected"){
        $badgeClass = "rejected";
    }

    $fileUrl = "";
    if(!empty($doc['file_name'])){
        $fileUrl = "../uploads/documents/".$lead_id."/".$doc['id']."/".rawurlencode($doc['file_name']);
    }
?>

<article class="document-card partner-document-card">
    <div class="document-card-top">
        <div class="document-identity">
            <span class="document-type-icon"><i class="fa-regular fa-file-lines"></i></span>
            <div>
            <h3><?= htmlspecialchars($doc['document_name']); ?></h3>
            <p>Code: <strong><?= htmlspecialchars($doc['document_code']); ?></strong></p>
            </div>
        </div>
        <?php if((int)$doc['is_required'] == 1){ ?>
            <span class="required-label">Required</span>
        <?php } ?>
    </div>

    <div class="document-status">
        <span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($status); ?></span>
    </div>

    <?php if($status == "Pending"){ ?>
        <div class="pending-document-info">
<p style="font-size:14px; font-weight:600;">
    Awaiting Upload
</p>           
            <p>• Accepted: PDF, JPG, PNG</p>
            <p>• Max Size: 5 MB</p>
        </div>
    <?php } ?>

    <?php if(!empty($doc['original_name'])){ ?>
        <div class="document-upload-info">
            <div class="upload-info-status"><i class="fa-solid fa-circle-check"></i><strong>Uploaded</strong></div>
            <div class="upload-info-row"><i class="fa-regular fa-file"></i><span><?= htmlspecialchars($doc['original_name']); ?></span></div>
            <?php if(!empty($doc['uploaded_at'])){ ?><div class="upload-info-row"><i class="fa-regular fa-clock"></i><span><?= htmlspecialchars($doc['uploaded_at']); ?></span></div><?php } ?>
            <?php if(!empty($doc['verified_at'])){ ?><div class="upload-info-row verified-info"><i class="fa-solid fa-shield-check"></i><span>Verified <?= htmlspecialchars($doc['verified_at']); ?></span></div><?php } ?>
        </div>
    <?php } ?>

    <?php if($status == "Rejected" && !empty($doc['reject_reason'])){ ?>
        <div class="reject-box">
            <strong>Admin Remarks</strong>
            <p><?= nl2br(htmlspecialchars($doc['reject_reason'])); ?></p>
        </div>
    <?php } ?>

    <div class="document-actions partner-document-actions">
        <?php if($status == "Pending"){ ?>
            <a class="partner-action partner-action-primary" href="upload-document.php?lead_id=<?= $lead_id; ?>&document_id=<?= (int)$doc['id']; ?>"><i class="fa-solid fa-cloud-arrow-up"></i><span>Upload</span></a>
        <?php }elseif($status == "Rejected" || $status == "Uploaded"){ ?>
            <a class="partner-action partner-action-primary" href="upload-document.php?lead_id=<?= $lead_id; ?>&document_id=<?= (int)$doc['id']; ?>"><i class="fa-solid fa-rotate"></i><span>Upload Again</span></a>
        <?php } ?>

        <?php if($fileUrl != ""){ ?>
            <a class="partner-action partner-action-view" target="_blank" rel="noopener" href="<?= htmlspecialchars($fileUrl); ?>"><i class="fa-regular fa-eye"></i><span>View</span></a>
            <a class="partner-action partner-action-download" href="<?= htmlspecialchars($fileUrl); ?>" download><i class="fa-solid fa-download"></i><span>Download</span></a>
        <?php } ?>
    </div>

</article>

<?php } ?>

</div>

<div class="progress-box partner-progress-card">
    <div><span>Document completion</span><strong><?= $completedDocuments; ?>/<?= $totalDocuments; ?> complete</strong></div>
    <div class="partner-progress-track"><span style="width:<?= $totalDocuments > 0 ? round(($completedDocuments/$totalDocuments)*100) : 0; ?>%"></span></div>
</div>

</div>

</div>

</div>

<style>
.documents-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:22px;
}

.documents-header p{
    margin-top:6px;
    color:#64748b;
}

.documents-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:18px;
}

.document-card{
    background:#fff;
    border-radius:12px;
    padding:22px;
    box-shadow:0 6px 18px rgba(0,0,0,.07);
}

.document-card-top{
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin-bottom:14px;
}

.document-card h3{
    margin:0 0 8px;
    color:#111827;
}

.document-card p{
    margin:0;
    color:#475569;
}

.required-label{
    background:#e0f2fe;
    color:#0369a1;
    border-radius:20px;
    padding:5px 10px;
    font-size:12px;
    font-weight:600;
    height:max-content;
}

.uploaded{
    background:#0ea5e9;
}

.document-status,
.document-actions{
    margin-top:14px;
}

.file-name{
    margin-top:12px !important;
    font-size:14px;
    word-break:break-word;
}

.reject-box{
    margin-top:14px;
    background:#fee2e2;
    color:#991b1b;
    border-radius:10px;
    padding:12px;
}

.reject-box p{
    margin-top:6px;
    color:#991b1b;
}

.upload{
    background:#16a34a;
}

.download{
    background:#16a34a;
}

.progress-box,
.alert-success{
    background:#fff;
    border-radius:12px;
    padding:16px 20px;
    margin-top:20px;
    box-shadow:0 6px 18px rgba(0,0,0,.07);
}

.alert-success{
    margin:0 0 20px;
    background:#dcfce7;
    color:#166534;
}

small{
    display:block;
    margin-top:10px;
    color:#64748b;
}
</style>

<?php include "../includes/footer.php"; ?>
