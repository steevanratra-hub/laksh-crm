<?php

require_once "auth.php";

if($_SERVER['REQUEST_METHOD'] != "POST"){
    header("Location: all-leads.php");
    exit();
}

$partner_id = (int)$_SESSION['partner_id'];
$lead_id = isset($_POST['lead_id']) ? (int)$_POST['lead_id'] : 0;
$document_id = isset($_POST['document_id']) ? (int)$_POST['document_id'] : 0;

if($lead_id <= 0 || $document_id <= 0){
    die("Invalid Request.");
}

$checkLead = $conn->prepare("
SELECT id
FROM leads
WHERE id=?
AND partner_id=?
LIMIT 1
");
$checkLead->bind_param("ii", $lead_id, $partner_id);
$checkLead->execute();

if($checkLead->get_result()->num_rows == 0){
    die("Access Denied");
}

$checkDocument = $conn->prepare("
SELECT id, document_code
FROM documents_master
WHERE id=?
AND status='Active'
LIMIT 1
");
$checkDocument->bind_param("i", $document_id);
$checkDocument->execute();
$documentResult = $checkDocument->get_result();

if($documentResult->num_rows == 0){
    die("Document type not found.");
}

$document = $documentResult->fetch_assoc();

$existingStmt = $conn->prepare("
SELECT id, status
FROM lead_documents
WHERE lead_id=?
AND document_id=?
LIMIT 1
");
$existingStmt->bind_param("ii", $lead_id, $document_id);
$existingStmt->execute();
$existing = $existingStmt->get_result()->fetch_assoc();

if($existing && $existing['status'] == "Verified"){
    die("Verified documents cannot be replaced.");
}

$uploadFolder = "../uploads/documents/".$lead_id."/".$document_id."/";
$uploadError=''; $uploaded=secureUpload($_FILES['document_file'] ?? array(),$uploadFolder,$uploadError);
if(!$uploaded) die(e($uploadError));
$fileName=$uploaded['name']; $originalName=$uploaded['original'];
$status = "Uploaded";
$now = date("Y-m-d H:i:s");
$verifiedBy = null;
$verifiedAt = null;
$rejectReason = null;

if($existing){
    $oldFileStmt = $conn->prepare("
    SELECT file_name
    FROM lead_documents
    WHERE id=?
    LIMIT 1
    ");
    $oldFileStmt->bind_param("i", $existing['id']);
    $oldFileStmt->execute();
    $oldFile = $oldFileStmt->get_result()->fetch_assoc();

    if($oldFile && !empty($oldFile['file_name'])){
        $oldPath = $uploadFolder.$oldFile['file_name'];
        if(is_file($oldPath)){
            unlink($oldPath);
        }
    }

    $update = $conn->prepare("
    UPDATE lead_documents
    SET file_name=?,
        original_name=?,
        status=?,
        reject_reason=?,
        verified_by=?,
        verified_at=?,
        uploaded_by=?,
        uploaded_at=?
    WHERE id=?
    ");
    $update->bind_param(
        "ssssisisi",
        $fileName,
        $originalName,
        $status,
        $rejectReason,
        $verifiedBy,
        $verifiedAt,
        $partner_id,
        $now,
        $existing['id']
    );

    if(!$update->execute()){
        die("Database Error: ".$update->error);
    }
}else{
    $insert = $conn->prepare("
    INSERT INTO lead_documents
    (lead_id, document_id, file_name, original_name, status, uploaded_by, uploaded_at)
    VALUES
    (?, ?, ?, ?, ?, ?, ?)
    ");
    $insert->bind_param(
        "iisssis",
        $lead_id,
        $document_id,
        $fileName,
        $originalName,
        $status,
        $partner_id,
        $now
    );

    if(!$insert->execute()){
        die("Database Error: ".$insert->error);
    }
}

activityLog($conn,'Document Uploaded','Documents','Lead #'.$lead_id.' document #'.$document_id);
addNotificationForAllAdmins($conn,'Document Uploaded','A document was uploaded for Lead #'.$lead_id.'.','info','view-documents.php?lead_id='.$lead_id);

header("Location: documents.php?lead_id=".$lead_id."&uploaded=1");
exit();

?>

