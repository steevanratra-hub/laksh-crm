<?php

require_once "../config/config.php";
require_once "../config/auth.php";

$lead_id = isset($_GET['lead_id']) ? (int)$_GET['lead_id'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

function documentBadgeClass($status){
    if($status == "Uploaded"){
        return "uploaded";
    }

    if($status == "Verified"){
        return "approved";
    }

    if($status == "Rejected"){
        return "rejected";
    }

    return "pending";
}

function customerDocumentStatus($uploadedCount, $rejectedCount, $requiredCount, $verifiedRequiredCount){
    if($rejectedCount > 0){
        return "Rejected";
    }

    if($requiredCount > 0 && $verifiedRequiredCount >= $requiredCount){
        return "Completed";
    }

    if($uploadedCount > 0){
        return "Pending Verification";
    }

    return "Pending Upload";
}

$totalDocsStmt = $conn->prepare("
SELECT COUNT(*) AS total
FROM documents_master
WHERE status='Active'
");
$totalDocsStmt->execute();
$totalActiveDocuments = (int)$totalDocsStmt->get_result()->fetch_assoc()['total'];

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<?php if($lead_id > 0){

    $leadStmt = $conn->prepare("
    SELECT
        l.id,
        l.customer_name,
        l.mobile,
        l.loan_type,
        p.partner_name
    FROM leads l
    LEFT JOIN partners p ON p.id = l.partner_id
    WHERE l.id=?
    LIMIT 1
    ");
    $leadStmt->bind_param("i", $lead_id);
    $leadStmt->execute();
    $leadResult = $leadStmt->get_result();

    if($leadResult->num_rows == 0){
        die("Customer not found.");
    }

    $lead = $leadResult->fetch_assoc();

    $documentsStmt = $conn->prepare("
    SELECT
        dm.id AS document_id,
        dm.document_code,
        dm.document_name,
        dm.is_required,
        ld.id AS lead_document_id,
        ld.file_name,
        ld.original_name,
        ld.status AS document_status,
        ld.reject_reason,
        ld.uploaded_at,
        ld.verified_at
    FROM documents_master dm
    LEFT JOIN (
        SELECT lead_id, document_id, MAX(id) AS latest_id
        FROM lead_documents
        WHERE lead_id=?
        GROUP BY lead_id, document_id
    ) latest_docs ON latest_docs.document_id = dm.id
    LEFT JOIN lead_documents ld ON ld.id = latest_docs.latest_id
    WHERE dm.status='Active'
    ORDER BY dm.sort_order ASC, dm.id ASC
    ");
    $documentsStmt->bind_param("i", $lead_id);
    $documentsStmt->execute();
    $documents = $documentsStmt->get_result();

?>

<div class="documents-header">
    <div>
        <h2>Customer Documents</h2>
        <p>Review and verify uploaded documents for this customer.</p>
    </div>
    <a class="btn-sm view" href="view-documents.php">Back to Customers</a>
</div>

<?php if(isset($_GET['verified'])){ ?>
<div class="alert-success">Document verified successfully.</div>
<?php } ?>

<?php if(isset($_GET['rejected'])){ ?>
<div class="alert-danger">Document rejected successfully.</div>
<?php } ?>

<div class="customer-card">
    <div>
        <span>Customer Name</span>
        <strong><?= htmlspecialchars($lead['customer_name']); ?></strong>
    </div>
    <div>
        <span>Mobile</span>
        <strong><?= htmlspecialchars($lead['mobile']); ?></strong>
    </div>
    <div>
        <span>Loan Type</span>
        <strong><?= htmlspecialchars($lead['loan_type']); ?></strong>
    </div>
    <div>
        <span>Partner Name</span>
        <strong><?= htmlspecialchars($lead['partner_name'] ?: "Admin"); ?></strong>
    </div>
</div>

<div class="documents-list">

<?php while($document = $documents->fetch_assoc()){
    $status = $document['document_status'] ?: "Pending";
    $badgeClass = documentBadgeClass($status);
    $hasFile = !empty($document['file_name']) && !empty($document['lead_document_id']);
    $fileUrl = "";

    if($hasFile){
        $fileUrl = "../uploads/documents/".$lead_id."/".$document['document_id']."/".rawurlencode($document['file_name']);
    }
?>

<div class="document-row-card">
    <div class="document-row-main">
        <div>
            <h3><?= htmlspecialchars($document['document_name']); ?></h3>
            <p>Code: <strong><?= htmlspecialchars($document['document_code']); ?></strong></p>
            <?php if((int)$document['is_required'] == 1){ ?>
                <span class="required-label">Required</span>
            <?php } ?>
        </div>
        <div class="document-current-status">
            <span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($status); ?></span>
        </div>
    </div>

    <?php if($hasFile){ ?>
        <p class="file-name"><?= htmlspecialchars($document['original_name']); ?></p>
    <?php } ?>

    <?php if($status == "Rejected" && !empty($document['reject_reason'])){ ?>
        <div class="reject-reason-box">
            <strong>Reject Reason</strong>
            <p><?= nl2br(htmlspecialchars($document['reject_reason'])); ?></p>
            <small>Upload Again Pending</small>
        </div>
    <?php } ?>

    <div class="document-actions">
        <?php if($hasFile){ ?>
            <a class="btn-sm view" target="_blank" href="<?= htmlspecialchars($fileUrl); ?>">View</a>
            <a class="btn-sm download" href="download-document.php?id=<?= (int)$document['lead_document_id']; ?>">Download</a>
        <?php } ?>

        <?php if($status == "Uploaded"){ ?>
            <a class="btn-sm verify" href="verify-document.php?id=<?= (int)$document['lead_document_id']; ?>&action=verify&lead_id=<?= $lead_id; ?>">Verify</a>
            <button type="button" class="btn-sm reject-button" data-document-id="<?= (int)$document['lead_document_id']; ?>" data-document-name="<?= htmlspecialchars($document['document_name']); ?>">Reject</button>
        <?php } ?>
    </div>

    <?php if(!empty($document['uploaded_at'])){ ?>
        <small>Uploaded: <?= htmlspecialchars($document['uploaded_at']); ?></small>
    <?php } ?>

    <?php if(!empty($document['verified_at'])){ ?>
        <small>Verified/Reviewed: <?= htmlspecialchars($document['verified_at']); ?></small>
    <?php } ?>
</div>

<?php } ?>

</div>

<div id="rejectModal" class="modal-overlay">
    <div class="modal-card">
        <h3>Reject Document</h3>
        <p id="rejectDocumentName"></p>
        <form method="POST" action="verify-document.php">
            <input type="hidden" name="id" id="rejectDocumentId">
            <input type="hidden" name="action" value="reject">
            <input type="hidden" name="lead_id" value="<?= $lead_id; ?>">

            <div class="form-group">
                <label>Reject Reason</label>
                <textarea name="reject_reason" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn">Reject Document</button>
            <button type="button" class="btn-sm view" id="closeRejectModal">Cancel</button>
        </form>
    </div>
</div>

<?php }else{

    $customersStmt = $conn->prepare("
    SELECT
        l.id,
        l.customer_name,
        l.mobile,
        l.loan_type,
        p.partner_name,
        COALESCE(doc_counts.uploaded_count, 0) AS uploaded_count,
        COALESCE(doc_counts.rejected_count, 0) AS rejected_count,
        COALESCE(doc_counts.verified_required_count, 0) AS verified_required_count,
        required_docs.required_count
    FROM leads l
    LEFT JOIN partners p ON p.id = l.partner_id
    CROSS JOIN (
        SELECT COUNT(*) AS required_count
        FROM documents_master
        WHERE status='Active'
        AND is_required=1
    ) required_docs
    LEFT JOIN (
        SELECT
            ld.lead_id,
            COUNT(CASE WHEN ld.file_name IS NOT NULL AND ld.file_name != '' THEN 1 END) AS uploaded_count,
            SUM(CASE WHEN ld.status='Rejected' THEN 1 ELSE 0 END) AS rejected_count,
            SUM(CASE WHEN ld.status='Verified' AND dm.is_required=1 THEN 1 ELSE 0 END) AS verified_required_count
        FROM (
            SELECT lead_id, document_id, MAX(id) AS latest_id
            FROM lead_documents
            GROUP BY lead_id, document_id
        ) latest_docs
        INNER JOIN lead_documents ld ON ld.id = latest_docs.latest_id
        INNER JOIN documents_master dm ON dm.id = ld.document_id
        WHERE dm.status='Active'
        GROUP BY ld.lead_id
    ) doc_counts ON doc_counts.lead_id = l.id
    WHERE (? = '' OR l.customer_name LIKE ? OR l.mobile LIKE ? OR l.loan_type LIKE ? OR p.partner_name LIKE ?)
    ORDER BY l.id DESC
    ");
    $keyword = "%".$search."%";
    $customersStmt->bind_param("sssss", $search, $keyword, $keyword, $keyword, $keyword);
    $customersStmt->execute();
    $customers = $customersStmt->get_result();

?>

<h2>View Documents</h2>

<?php if(isset($_GET['verified'])){ ?>
<div class="alert-success">Document verified successfully.</div>
<?php } ?>

<?php if(isset($_GET['rejected'])){ ?>
<div class="alert-danger">Document rejected successfully.</div>
<?php } ?>

<form method="GET" class="document-search-form">
    <input type="text" name="search" class="form-control" placeholder="Search customer, mobile, loan type or partner" value="<?= htmlspecialchars($search); ?>">
    <button type="submit" class="btn">Search</button>
    <a href="view-documents.php" class="btn-sm view">Reset</a>
</form>

<table class="table">
<tr>
    <th>Customer</th>
    <th>Mobile</th>
    <th>Partner Name</th>
    <th>Documents</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if($customers->num_rows == 0){ ?>
<tr>
    <td colspan="6">No customers found.</td>
</tr>
<?php } ?>

<?php while($customer = $customers->fetch_assoc()){
    $customerStatus = customerDocumentStatus(
        (int)$customer['uploaded_count'],
        (int)$customer['rejected_count'],
        (int)$customer['required_count'],
        (int)$customer['verified_required_count']
    );

    $statusClass = "pending";
    if($customerStatus == "Pending Verification"){
        $statusClass = "uploaded";
    }elseif($customerStatus == "Rejected"){
        $statusClass = "rejected";
    }elseif($customerStatus == "Completed"){
        $statusClass = "approved";
    }
?>
<tr>
    <td><?= htmlspecialchars($customer['customer_name']); ?></td>
    <td><?= htmlspecialchars($customer['mobile']); ?></td>
    <td><?= htmlspecialchars($customer['partner_name'] ?: "Admin"); ?></td>
    <td><span class="document-count"><?= (int)$customer['uploaded_count']; ?> / <?= $totalActiveDocuments; ?></span></td>
    <td><span class="badge <?= $statusClass; ?>"><?= htmlspecialchars($customerStatus); ?></span></td>
    <td><a class="btn-sm view" href="view-documents.php?lead_id=<?= (int)$customer['id']; ?>">View</a></td>
</tr>
<?php } ?>

</table>

<?php } ?>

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

.customer-card{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:16px;
    background:#fff;
    border-radius:12px;
    padding:20px;
    margin-bottom:22px;
    box-shadow:0 6px 18px rgba(0,0,0,.07);
}

.customer-card span{
    display:block;
    color:#64748b;
    font-size:13px;
    margin-bottom:6px;
}

.customer-card strong{
    color:#111827;
}

.documents-list{
    display:grid;
    gap:16px;
}

.document-row-card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 6px 18px rgba(0,0,0,.07);
}

.document-row-main{
    display:flex;
    justify-content:space-between;
    gap:16px;
}

.document-row-main h3{
    margin:0 0 8px;
    color:#111827;
}

.document-row-main p,
.file-name{
    margin:0 0 10px;
    color:#475569;
}

.required-label{
    display:inline-block;
    background:#e0f2fe;
    color:#0369a1;
    border-radius:20px;
    padding:5px 10px;
    font-size:12px;
    font-weight:600;
}

.document-current-status{
    min-width:150px;
    text-align:right;
}

.document-actions{
    margin-top:14px;
}

.uploaded{
    background:#0ea5e9;
}

.verify,
.download{
    background:#16a34a;
}

.reject-button{
    border:none;
    background:#dc2626;
    cursor:pointer;
}

.document-count{
    display:inline-block;
    padding:6px 12px;
    background:#2563eb;
    color:#fff;
    border-radius:20px;
    font-weight:600;
}

.document-search-form{
    display:flex;
    gap:10px;
    align-items:center;
    margin:20px 0;
}

.document-search-form .form-control{
    max-width:420px;
}

.alert-success,
.alert-danger{
    padding:15px;
    border-radius:8px;
    margin:0 0 20px;
    font-weight:600;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
}

.alert-danger{
    background:#fee2e2;
    color:#991b1b;
}

.reject-reason-box{
    margin-top:14px;
    background:#fee2e2;
    color:#991b1b;
    border-radius:10px;
    padding:12px;
}

.reject-reason-box p{
    margin:6px 0;
    color:#991b1b;
}

.reject-reason-box small,
small{
    display:block;
    margin-top:8px;
    color:#64748b;
}

.modal-overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.55);
    align-items:center;
    justify-content:center;
    padding:20px;
    z-index:999;
}

.modal-overlay.active{
    display:flex;
}

.modal-card{
    width:100%;
    max-width:520px;
    background:#fff;
    border-radius:12px;
    padding:24px;
    box-shadow:0 20px 45px rgba(0,0,0,.18);
}

.modal-card h3{
    margin-bottom:8px;
}

.modal-card p{
    margin-bottom:18px;
    color:#64748b;
}

textarea.form-control{
    min-height:120px;
    resize:vertical;
}
</style>

<script>
(function(){
    var modal = document.getElementById('rejectModal');
    if(!modal){
        return;
    }

    var documentId = document.getElementById('rejectDocumentId');
    var documentName = document.getElementById('rejectDocumentName');
    var closeButton = document.getElementById('closeRejectModal');
    var buttons = document.querySelectorAll('.reject-button');

    buttons.forEach(function(button){
        button.addEventListener('click', function(){
            documentId.value = button.getAttribute('data-document-id');
            documentName.textContent = button.getAttribute('data-document-name');
            modal.classList.add('active');
        });
    });

    closeButton.addEventListener('click', function(){
        modal.classList.remove('active');
    });

    modal.addEventListener('click', function(event){
        if(event.target === modal){
            modal.classList.remove('active');
        }
    });
})();
</script>

<?php include "../includes/footer.php"; ?>
