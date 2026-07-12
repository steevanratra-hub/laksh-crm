<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if(!isset($_GET['id']) || (int)$_GET['id'] <= 0){
    die("Invalid Request.");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
SELECT
    ld.lead_id,
    ld.document_id,
    ld.file_name,
    ld.original_name
FROM lead_documents ld
WHERE ld.id=?
AND ld.file_name IS NOT NULL
LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Document not found.");
}

$document = $result->fetch_assoc();
$file = "../uploads/documents/".$document['lead_id']."/".$document['document_id']."/".$document['file_name'];

if(!is_file($file)){
    die("File does not exist.");
}

$extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$mime = "application/octet-stream";

switch($extension){
    case "pdf":
        $mime = "application/pdf";
        break;
    case "jpg":
    case "jpeg":
        $mime = "image/jpeg";
        break;
    case "png":
        $mime = "image/png";
        break;
    case "doc":
        $mime = "application/msword";
        break;
    case "docx":
        $mime = "application/vnd.openxmlformats-officedocument.wordprocessingml.document";
        break;
}

$downloadName = $document['original_name'] ?: $document['file_name'];

header("Content-Type: ".$mime);
header("Content-Disposition: attachment; filename=\"".basename($downloadName)."\"");
header("Content-Length: ".filesize($file));
readfile($file);
exit();

?>
