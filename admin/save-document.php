<?php

require_once "../config/config.php";
require_once "../config/auth.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $lead_id = validInt($_POST['lead_id'] ?? null);
    $document_type = preg_replace('/[^A-Za-z0-9_-]/','',cleanInput($_POST['document_type'] ?? '',80));

    $file = $_FILES['document'] ?? array();
    if($lead_id && $document_type!==''){
        $uploadDir = "../uploads/".strtolower($document_type)."/";
        $uploadError=''; $uploaded=secureUpload($file,$uploadDir,$uploadError);
        if($uploaded){
            $fileName=$uploaded['name'];

            $stmt = $conn->prepare("
            INSERT INTO documents
            (lead_id,document_type,file_name)
            VALUES(?,?,?)
            ");

            $stmt->bind_param(
                "iss",
                $lead_id,
                $document_type,
                $fileName
            );

            $stmt->execute();
            activityLog($conn,'Document Uploaded','Documents','Lead #'.$lead_id.' - '.$document_type);

            header("Location: upload-document.php?success=1");
            exit();

        }else{

            echo e($uploadError ?: "File upload failed.");

        }

    }else{

        echo "Invalid lead or document type.";

    }

}
?>
